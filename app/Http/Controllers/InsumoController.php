<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\InsumoMovimiento;
use App\Models\Personal;
use Illuminate\Http\Request;

class InsumoController extends Controller
{
    public function index(Request $request)
    {
        $insumos = Insumo::query()
            ->when($request->categoria, fn ($q) => $q->where('categoria', $request->categoria))
            ->when($request->q, fn ($q) => $q->where('nombre', 'like', '%' . $request->q . '%'))
            ->orderBy('categoria')->orderBy('nombre')->paginate(20)->withQueryString();
        return view('insumos.index', compact('insumos'));
    }

    public function create()
    {
        return view('insumos.create', ['insumo' => new Insumo(['categoria' => 'otro', 'unidad' => 'unidad'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        $inicial = (float) ($request->input('cantidad_inicial', 0));
        $insumo = Insumo::create($data);
        if ($inicial > 0) {
            $insumo->movimientos()->create(['fecha' => now(), 'tipo' => 'entrada', 'cantidad' => $inicial, 'nota' => 'Entrada inicial']);
        }
        return redirect()->route('insumos.show', $insumo)->with('ok', 'Insumo registrado.');
    }

    public function show(Insumo $insumo)
    {
        $insumo->load('movimientos');
        $personal = Personal::where('activo', true)->orderBy('nombre')->get();
        return view('insumos.show', compact('insumo', 'personal'));
    }

    public function edit(Insumo $insumo)
    {
        return view('insumos.edit', compact('insumo'));
    }

    public function update(Request $request, Insumo $insumo)
    {
        $insumo->update($this->validar($request));
        return redirect()->route('insumos.show', $insumo)->with('ok', 'Insumo actualizado.');
    }

    public function destroy(Insumo $insumo)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $insumo->delete();
        return redirect()->route('insumos.index')->with('ok', 'Insumo eliminado.');
    }

    public function movimiento(Request $request, Insumo $insumo)
    {
        $data = $request->validate([
            'fecha'       => 'required|date',
            'tipo'        => 'required|in:entrada,salida',
            'cantidad'    => 'required|numeric|min:0',
            'responsable' => 'nullable|string|max:255',
            'nota'        => 'nullable|string|max:255',
        ]);
        $insumo->movimientos()->create($data);
        return back()->with('ok', 'Movimiento registrado.');
    }

    public function borrarMovimiento(Insumo $insumo, InsumoMovimiento $movimiento)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $movimiento->delete();
        return back()->with('ok', 'Movimiento eliminado.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'codigo'        => 'nullable|string|max:50',
            'nombre'        => 'required|string|max:255',
            'categoria'     => 'required|in:trapos,fibra,alambrina,esponja,otro',
            'unidad'        => 'required|string|max:20',
            'alerta_minima' => 'required|numeric|min:0',
        ]);
    }
}
