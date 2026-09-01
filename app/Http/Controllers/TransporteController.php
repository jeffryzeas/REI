<?php

namespace App\Http\Controllers;

use App\Models\Transporte;
use Illuminate\Http\Request;

class TransporteController extends Controller
{
    public function index(Request $request)
    {
        $transportes = Transporte::query()->when($request->q, fn($qy)=>$qy->where('transportista','like','%'.$request->q.'%')->orWhere('placa','like','%'.$request->q.'%'))->orderBy('transportista')->paginate(20)->withQueryString();
        return view('transportes.index', compact('transportes'));
    }

    public function create()
    {
        return view('transportes.create', ['transporte' => new Transporte(['activo' => true])]);
    }

    public function store(Request $request)
    {
        Transporte::create($this->validar($request));
        return redirect()->route('transportes.index')->with('ok', 'Transporte guardado.');
    }

    public function edit(Transporte $transporte)
    {
        return view('transportes.edit', compact('transporte'));
    }

    public function update(Request $request, Transporte $transporte)
    {
        $transporte->update($this->validar($request));
        return redirect()->route('transportes.index')->with('ok', 'Transporte actualizado.');
    }

    public function destroy(Transporte $transporte)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $enUso = \App\Models\Despacho::where('transportista', $transporte->transportista)
                ->orWhere('conductor', $transporte->conductor)
                ->orWhere('placa', $transporte->placa)->exists();
        if ($enUso) {
            return back()->with('error', 'No se puede eliminar: el transporte ya está usado en despachos.');
        }
        $transporte->delete();
        return redirect()->route('transportes.index')->with('ok', 'Transporte eliminado.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'transportista' => 'required|string|max:255',
            'conductor'     => 'nullable|string|max:255',
            'placa'         => 'nullable|string|max:50',
            'vehiculo'      => 'nullable|string|max:255',
            'activo'        => 'nullable|boolean',
        ]);
        $data['activo'] = $request->boolean('activo');
        return $data;
    }
}
