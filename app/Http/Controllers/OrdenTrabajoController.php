<?php

namespace App\Http\Controllers;

use App\Models\OrdenTrabajo;
use Illuminate\Http\Request;

class OrdenTrabajoController extends Controller
{
    public function index(Request $request)
    {
        $ordenes = OrdenTrabajo::query()
            ->when($request->q, function ($qy) use ($request) {
                $t = '%' . $request->q . '%';
                $qy->where(fn ($w) => $w->where('numero', 'like', $t)->orWhere('codigo', 'like', $t)->orWhere('cliente', 'like', $t)->orWhere('codigo_lote', 'like', $t));
            })
            ->when($request->estado, fn ($qy) => $qy->where('estado', $request->estado))
            ->orderByDesc('id')->paginate(15)->withQueryString();
        return view('ordenes.index', compact('ordenes'));
    }

    // La OT NO se crea manualmente: siempre nace de un Despacho.

    public function show(OrdenTrabajo $orden)
    {
        $orden->load('despachos', 'certificados', 'etiquetas');
        return view('ordenes.show', compact('orden'));
    }

    public function edit(OrdenTrabajo $orden)
    {
        return view('ordenes.edit', compact('orden'));
    }

    public function update(Request $request, OrdenTrabajo $orden)
    {
        $data = $this->validar($request);
        $data = array_merge($data, $this->extras($request));
        unset($data['codigo_lote']); // el codigo no se escribe a mano
        $orden->update($data);

        // Solo viaje y fecha reconstruyen el codigo de lote (y lo propagan).
        $orden->actualizarCodigos();

        return redirect()->route('ordenes.show', $orden)->with('ok', 'Orden de Trabajo actualizada.');
    }

    public function destroy(OrdenTrabajo $orden)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $orden->delete();
        return redirect()->route('ordenes.index')->with('ok', 'Orden de Trabajo eliminada.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'numero_viaje'     => 'nullable|integer|min:1',
            'fecha'            => 'nullable|date',
            'cliente'          => 'required|string',
            'contacto'         => 'nullable|string',
            'orden_compra'     => 'nullable|string',
            'responsable'      => 'nullable|string',
            'supervisor'       => 'nullable|string',
            'prioridad'        => 'required|in:alta,media,baja',
            'codigo_lote'      => 'nullable|string',
            'tipo_envase'      => 'required|in:metalico,plastico,ibc',
            'capacidad'        => 'nullable|string',
            'cant_procedencia' => 'nullable|integer',
            'cant_procesar'    => 'nullable|integer',
            'cantidad'         => 'nullable|integer',
            'presion_aire'     => 'nullable|string',
            'pintura'          => 'nullable|string',
            'thinner'          => 'nullable|string',
            'hora_inicio'      => 'nullable',
            'hora_fin'         => 'nullable',
            'elaboro'          => 'nullable|string',
            'reviso'           => 'nullable|string',
            'aprobo'           => 'nullable|string',
            'observacion_servicios' => 'nullable|string',
            'estado'           => 'required|in:pendiente,finalizada,archivada',
        ]);
    }

    private function extras(Request $request): array
    {
        return [
            'cliente_entregar' => $request->input('cliente_entregar', []),
            'servicios'        => $request->input('servicios', []),
            'equipos'          => $request->input('equipos', []),
            'desechos'         => $request->input('desechos', []),
            'epp'              => $request->input('epp', []),
        ];
    }
}
