<?php

namespace App\Http\Controllers;

use App\Models\Desecho;
use App\Models\Personal;
use Illuminate\Http\Request;

class DesechoController extends Controller
{
    public function index(Request $request)
    {
        $desechos = Desecho::query()
            ->when($request->mes, fn ($q) => $q->whereYear('fecha', substr($request->mes, 0, 4))->whereMonth('fecha', substr($request->mes, 5, 2)))
            ->when($request->q, fn ($q) => $q->where(fn ($w) => $w->where('origen', 'like', '%' . $request->q . '%')->orWhere('tipo_residuo', 'like', '%' . $request->q . '%')->orWhere('quien_saco', 'like', '%' . $request->q . '%')))
            ->orderByDesc('fecha')->orderByDesc('id')->paginate(20)->withQueryString();
        $pesoTotal = (clone $desechos->getCollection())->sum('peso');
        return view('desechos.index', compact('desechos', 'pesoTotal'));
    }

    public function create()
    {
        return view('desechos.create', [
            'desecho'  => new Desecho(['fecha' => now()]),
            'personal' => Personal::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Desecho::create($this->validar($request));
        return redirect()->route('desechos.index')->with('ok', 'Desecho registrado.');
    }

    public function edit(Desecho $desecho)
    {
        return view('desechos.edit', [
            'desecho'  => $desecho,
            'personal' => Personal::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Desecho $desecho)
    {
        $desecho->update($this->validar($request));
        return redirect()->route('desechos.index')->with('ok', 'Desecho actualizado.');
    }

    public function destroy(Desecho $desecho)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $desecho->delete();
        return redirect()->route('desechos.index')->with('ok', 'Desecho eliminado.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'fecha'        => 'required|date',
            'peso'         => 'nullable|numeric|min:0',
            'origen'       => 'nullable|string|max:255',
            'tipo_estanon' => 'nullable|string|max:255',
            'tipo_residuo' => 'nullable|string|max:255',
            'quien_saco'   => 'nullable|string|max:255',
            'nota'         => 'nullable|string|max:255',
        ]);
    }
}
