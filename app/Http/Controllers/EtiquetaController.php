<?php

namespace App\Http\Controllers;

use App\Models\Etiqueta;
use App\Models\OrdenTrabajo;
use Illuminate\Http\Request;

class EtiquetaController extends Controller
{
    public function index()
    {
        $etiquetas = Etiqueta::with('ordenTrabajo')->orderByDesc('id')->paginate(15);
        return view('etiquetas.index', compact('etiquetas'));
    }

    public function create()
    {
        $etiqueta = new Etiqueta(['fecha_entrega' => now()]);
        $ordenes  = OrdenTrabajo::orderByDesc('id')->get();
        return view('etiquetas.create', compact('etiqueta', 'ordenes'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        $data['calibre'] = Etiqueta::formatoCalibre($request->input('calibre_mm'));
        Etiqueta::create($data);
        return redirect()->route('etiquetas.index')->with('ok', 'Etiqueta generada.');
    }

    public function show(Etiqueta $etiqueta)
    {
        $etiqueta->load('ordenTrabajo');
        return view('etiquetas.show', compact('etiqueta'));
    }

    public function edit(Etiqueta $etiqueta)
    {
        $ordenes = OrdenTrabajo::orderByDesc('id')->get();
        return view('etiquetas.edit', compact('etiqueta', 'ordenes'));
    }

    public function update(Request $request, Etiqueta $etiqueta)
    {
        $data = $this->validar($request);
        $data['calibre'] = Etiqueta::formatoCalibre($request->input('calibre_mm'));
        $etiqueta->update($data);
        return redirect()->route('etiquetas.index')->with('ok', 'Etiqueta actualizada.');
    }

    public function destroy(Etiqueta $etiqueta)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $etiqueta->delete();
        return redirect()->route('etiquetas.index')->with('ok', 'Etiqueta eliminada.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'orden_trabajo_id' => 'nullable|exists:ordenes_trabajo,id',
            'fecha_entrega'    => 'nullable|date',
            'proveedor'        => 'nullable|string',
            'empresa'          => 'nullable|string',
            'codigo_ot'        => 'nullable|string',
            'calibre_mm'       => 'nullable|numeric',
            'numero_lote'      => 'nullable|string',
        ]);
    }
}
