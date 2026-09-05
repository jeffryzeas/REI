<?php

namespace App\Http\Controllers;

use App\Models\Pintura;
use App\Models\PinturaGasto;
use App\Models\Personal;
use Illuminate\Http\Request;

class PinturaController extends Controller
{
    public function index(Request $request)
    {
        $pinturas = Pintura::query()
            ->when($request->estado, fn ($q) => $q->where('estado', $request->estado))
            ->when($request->q, fn ($q) => $q->where('nombre', 'like', '%' . $request->q . '%'))
            ->orderByDesc('id')->paginate(15)->withQueryString();
        return view('pinturas.index', compact('pinturas'));
    }

    public function create()
    {
        $pintura = new Pintura(['cubetas_total' => 0, 'alerta_minima' => 1]);
        return view('pinturas.create', compact('pintura'));
    }

    public function store(Request $request)
    {
        Pintura::create($this->validar($request));
        return redirect()->route('pinturas.index')->with('ok', 'Pintura registrada.');
    }

    public function show(Pintura $pintura)
    {
        $pintura->load('gastos', 'entradas');
        $personal = Personal::where('activo', true)->orderBy('nombre')->get();
        return view('pinturas.show', compact('pintura', 'personal'));
    }

    public function edit(Pintura $pintura)
    {
        return view('pinturas.edit', compact('pintura'));
    }

    public function update(Request $request, Pintura $pintura)
    {
        $pintura->update($this->validar($request));
        return redirect()->route('pinturas.show', $pintura)->with('ok', 'Pintura actualizada.');
    }

    public function destroy(Pintura $pintura)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $pintura->delete();
        return redirect()->route('pinturas.index')->with('ok', 'Pintura eliminada.');
    }

    public function agregarEntrada(Request $request, Pintura $pintura)
    {
        $data = $request->validate([
            'fecha'       => 'required|date',
            'cubetas'     => 'required|numeric|min:0',
            'descripcion' => 'nullable|string|max:255',
            'responsable' => 'nullable|string|max:255',
        ]);
        // Se registra la entrada (con descripción para auditoría) y suma al mismo código.
        $pintura->entradas()->create($data);
        $pintura->increment('cubetas_total', $data['cubetas']);
        return back()->with('ok', 'Entrada registrada.');
    }

    public function gasto(Request $request, Pintura $pintura)
    {
        $data = $request->validate([
            'fecha'              => 'required|date',
            'cubetas'            => 'required|numeric|min:0',
            'estanones_pintados' => 'nullable|integer|min:0',
            'color'              => 'nullable|string|max:255',
            'responsable'        => 'nullable|string|max:255',
            'nota'               => 'nullable|string|max:255',
        ]);
        $pintura->gastos()->create($data);
        return back()->with('ok', 'Gasto de pintura registrado.');
    }

    public function borrarGasto(Pintura $pintura, PinturaGasto $gasto)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $gasto->delete();
        return back()->with('ok', 'Gasto eliminado.');
    }

    public function finalizar(Pintura $pintura)
    {
        $pintura->update(['estado' => $pintura->estado === 'finalizado' ? 'activo' : 'finalizado']);
        return back()->with('ok', 'Estado actualizado.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'codigo'        => 'nullable|string|max:50',
            'nombre'        => 'required|string|max:255',
            'color'         => 'nullable|string|max:255',
            'cubetas_total' => 'required|numeric|min:0',
            'alerta_minima' => 'required|numeric|min:0',
        ]);
    }
}
