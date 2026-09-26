<?php

namespace App\Http\Controllers;

use App\Models\Boleta;
use App\Models\Cliente;
use App\Models\Despacho;
use App\Models\OrdenTrabajo;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:120',
            'estado' => 'nullable|in:activo,inactivo',
        ]);

        $q = trim((string) $request->input('q', ''));
        $clientes = Cliente::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . $q . '%';
                $query->where(function ($w) use ($like) {
                    $w->where('nombre', 'like', $like)
                        ->orWhere('contacto', 'like', $like)
                        ->orWhere('telefono', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('direccion', 'like', $like);
                });
            })
            ->when($request->estado === 'activo', fn ($query) => $query->where('activo', true))
            ->when($request->estado === 'inactivo', fn ($query) => $query->where('activo', false))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(20)
            ->withQueryString();

        $resumen = [
            'total' => Cliente::count(),
            'activos' => Cliente::where('activo', true)->count(),
            'inactivos' => Cliente::where('activo', false)->count(),
            'conCorreo' => Cliente::whereNotNull('email')->where('email', '<>', '')->count(),
        ];

        return view('clientes.index', compact('clientes', 'resumen'));
    }

    public function create()
    {
        return view('clientes.create', ['cliente' => new Cliente(['activo' => true])]);
    }

    public function store(Request $request)
    {
        $cliente = Cliente::create($this->validar($request));
        return redirect()->route('clientes.show', $cliente)->with('ok', 'Cliente guardado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        $ordenes = OrdenTrabajo::where('cliente', $cliente->nombre)->orderByDesc('fecha')->limit(8)->get();
        $despachos = Despacho::where('cliente', $cliente->nombre)->orderByDesc('fecha')->limit(8)->get();
        $boletas = Boleta::query()
            ->where(function ($q) use ($cliente) {
                $q->where(function ($w) use ($cliente) {
                    $w->where('nombre_tipo', 'cliente')->where('nombre_referencia_id', $cliente->id);
                })->orWhere(function ($w) use ($cliente) {
                    $w->whereNull('nombre_referencia_id')->where('nombre', $cliente->nombre);
                });
            })
            ->orderByDesc('fecha')->limit(8)->get();

        $resumen = [
            'ordenes' => OrdenTrabajo::where('cliente', $cliente->nombre)->count(),
            'despachos' => Despacho::where('cliente', $cliente->nombre)->count(),
            'boletas' => Boleta::query()->where(function ($q) use ($cliente) {
                $q->where(function ($w) use ($cliente) {
                    $w->where('nombre_tipo', 'cliente')->where('nombre_referencia_id', $cliente->id);
                })->orWhere(function ($w) use ($cliente) {
                    $w->whereNull('nombre_referencia_id')->where('nombre', $cliente->nombre);
                });
            })->count(),
        ];

        return view('clientes.show', compact('cliente', 'ordenes', 'despachos', 'boletas', 'resumen'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $cliente->update($this->validar($request));
        return redirect()->route('clientes.show', $cliente)->with('ok', 'Cliente actualizado.');
    }

    public function destroy(Cliente $cliente)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');

        $enUso = Despacho::where('cliente', $cliente->nombre)->exists()
            || OrdenTrabajo::where('cliente', $cliente->nombre)->exists()
            || Boleta::query()->where(function ($q) use ($cliente) {
                $q->where(function ($w) use ($cliente) {
                    $w->where('nombre_tipo', 'cliente')->where('nombre_referencia_id', $cliente->id);
                })->orWhere('nombre', $cliente->nombre);
            })->exists();

        if ($enUso) {
            return back()->with('error', 'No se puede eliminar porque el cliente ya tiene movimientos relacionados. Puede marcarlo como inactivo.');
        }

        $cliente->delete();
        return redirect()->route('clientes.index')->with('ok', 'Cliente eliminado.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'contacto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string|max:255',
            'notas' => 'nullable|string|max:2000',
            'activo' => 'nullable|boolean',
        ]);

        foreach (['nombre', 'contacto', 'telefono', 'email', 'direccion', 'notas'] as $campo) {
            if (array_key_exists($campo, $data) && is_string($data[$campo])) {
                $data[$campo] = trim($data[$campo]);
                if ($data[$campo] === '' && $campo !== 'nombre') $data[$campo] = null;
            }
        }
        $data['activo'] = $request->boolean('activo');
        return $data;
    }
}
