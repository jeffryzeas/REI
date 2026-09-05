<?php

namespace App\Http\Controllers;

use App\Models\Solvente;
use App\Models\SolventeConsumo;
use App\Models\Personal;
use Illuminate\Http\Request;

class SolventeController extends Controller
{
    public function index(Request $request)
    {
        $solventes = Solvente::query()
            ->when($request->tipo, fn ($q) => $q->where('tipo', $request->tipo))
            ->when($request->estado, fn ($q) => $q->where('estado', $request->estado))
            ->when($request->q, fn ($q) => $q->where('nombre', 'like', '%' . $request->q . '%'))
            ->orderByDesc('id')->paginate(15)->withQueryString();
        return view('solventes.index', compact('solventes'));
    }

    public function create()
    {
        $solvente = new Solvente(['tipo' => 'thinner', 'proposito' => 'lavar', 'galones_total' => 55, 'fecha_inicio' => now()]);
        return view('solventes.create', [
            'solvente' => $solvente,
            'personal' => Personal::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        $data['rinde_por_cubeta'] = $data['rinde_por_cubeta'] ?? Solvente::rindeDefault($data['tipo']);
        $data['estado'] = 'activo';
        Solvente::create($data);
        return redirect()->route('solventes.index')->with('ok', 'Solvente registrado.');
    }

    public function show(Solvente $solvente)
    {
        $solvente->load('consumos');
        $personal = Personal::where('activo', true)->orderBy('nombre')->get();
        return view('solventes.show', compact('solvente', 'personal'));
    }

    public function edit(Solvente $solvente)
    {
        return view('solventes.edit', [
            'solvente' => $solvente,
            'personal' => Personal::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Solvente $solvente)
    {
        $solvente->update($this->validar($request));
        return redirect()->route('solventes.show', $solvente)->with('ok', 'Solvente actualizado.');
    }

    public function destroy(Solvente $solvente)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $solvente->delete();
        return redirect()->route('solventes.index')->with('ok', 'Solvente eliminado.');
    }

    /** Registrar un consumo (retiro) diario. */
    public function consumo(Request $request, Solvente $solvente)
    {
        $data = $request->validate([
            'fecha'            => 'required|date',
            'persona'          => 'nullable|string|max:255',
            'galones'          => 'required|numeric|min:0',
            'estanones_lavados'=> 'nullable|integer|min:0',
            'revisados'        => 'nullable|integer|min:0',
            'pendientes'       => 'nullable|integer|min:0',
            'nota'             => 'nullable|string|max:255',
        ]);
        $data['uso_vario'] = $request->boolean('uso_vario');
        // Si es de pintar o uso vario, no se piden detalles de lavado.
        if ($solvente->proposito !== 'lavar' || $data['uso_vario']) {
            $data['estanones_lavados'] = null;
            $data['revisados'] = null;
            $data['pendientes'] = null;
        }
        $solvente->consumos()->create($data);
        return back()->with('ok', 'Retiro registrado.');
    }

    public function borrarConsumo(Solvente $solvente, SolventeConsumo $consumo)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $consumo->delete();
        return back()->with('ok', 'Retiro eliminado.');
    }

    public function finalizar(Solvente $solvente)
    {
        $solvente->update(['estado' => $solvente->estado === 'finalizado' ? 'activo' : 'finalizado']);
        return back()->with('ok', 'Estado actualizado.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'tipo'             => 'required|in:thinner,varsol',
            'nombre'           => 'required|string|max:255',
            'responsable'      => 'nullable|string|max:255',
            'proposito'        => 'required|in:lavar,pintar',
            'codigo'           => 'nullable|string|max:50',
            'galones_total'    => 'required|numeric|min:0',
            'rinde_por_cubeta' => 'nullable|numeric|min:0',
            'fecha_inicio'     => 'nullable|date',
        ]);
    }
}
