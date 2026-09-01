<?php

namespace App\Http\Controllers;

use App\Models\Despacho;
use App\Models\OrdenTrabajo;
use App\Models\Certificado;
use App\Models\Etiqueta;
use App\Models\Cliente;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DespachoController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $despachos = Despacho::with('ordenTrabajo')
            ->when($request->q, function ($qy) use ($request) {
                $t = '%' . $request->q . '%';
                $qy->where(fn ($w) => $w->where('numero', 'like', $t)->orWhere('codigo', 'like', $t)->orWhere('cliente', 'like', $t)->orWhere('factura', 'like', $t));
            })
            ->when($request->estado, fn ($qy) => $qy->where('estado', $request->estado))
            ->orderByDesc('id')->paginate(15)->withQueryString();
        return view('despachos.index', compact('despachos'));
    }

    public function create()
    {
        $despacho = new Despacho([
            'fecha'        => now(),
            'numero_viaje' => Despacho::siguienteViaje(),
        ]);
        return view('despachos.create', [
            'despacho'   => $despacho,
            'clientes'   => Cliente::where('activo', true)->orderBy('nombre')->get(),
            'transportes'=> \App\Models\Transporte::where('activo', true)->orderBy('transportista')->get(),
            'receptores' => Personal::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    /**
     * El Despacho inicia el expediente. Genera OT + Certificado + Etiqueta.
     * La CANTIDAD no se pide aquí: se define al LLENAR (y de ahí pasa al certificado).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'numero_viaje'      => 'required|integer|min:1',
            'fecha'             => 'required|date',
            'factura'           => 'required|string',
            'orden_compra'      => 'required|string',
            'cliente'           => 'required|string',
            'contacto'          => 'nullable|string',
            'telefono'          => 'nullable|string',
            'direccion_entrega' => 'nullable|string',
            'transportista'     => 'nullable|string',
            'conductor'         => 'nullable|string',
            'placa'             => 'nullable|string',
            'recibe_cliente'    => 'nullable|string',
            'tipo_envase'       => 'required|in:metalico,plastico,ibc',
            'capacidad'         => 'nullable|string',
            'calibre_mm'        => 'nullable|numeric',
        ]);

        $despacho = DB::transaction(function () use ($data) {
            $viaje = (int) $data['numero_viaje'];
            $fecha = \Illuminate\Support\Carbon::parse($data['fecha']);

            // Secuencias y códigos
            $nCert = Certificado::siguienteSecuencia((int) $fecha->format('Y'));
            $cod   = Certificado::construirCodigos($fecha, $viaje, $nCert);
            $nDesp = Despacho::siguienteSecuencia((int) $fecha->format('Y'));
            $codD  = Despacho::construirCodigos($fecha, $viaje, $nDesp);

            // 1) ORDEN DE TRABAJO
            $orden = OrdenTrabajo::create([
                'numero'       => $cod['ot'],
                'codigo'       => $cod['ot_codigo'],
                'secuencia'    => $nCert,
                'fecha'        => $fecha,
                'cliente'      => $data['cliente'],
                'contacto'     => $data['contacto'] ?? null,
                'orden_compra' => $data['orden_compra'],
                'numero_viaje' => $viaje,
                'codigo_lote'  => $cod['lote'],
                'tipo_envase'  => $data['tipo_envase'],
                'capacidad'    => $data['capacidad'] ?? null,
                'cantidad'     => null, // se define al llenar
                'prioridad'    => 'alta',
                'estado'       => 'pendiente',
            ]);

            // 2) CERTIFICADO preliminar (cantidad pendiente)
            Certificado::create([
                'codigo'           => $cod['codigo'],
                'consecutivo'      => $cod['consecutivo'],
                'secuencia'        => $nCert,
                'orden_trabajo_id' => $orden->id,
                'cliente'          => $orden->cliente,
                'lote'             => $cod['lote'],
                'fecha_entrega'    => $fecha,
                'tipo_envase'      => OrdenTrabajo::tipoEnvaseTexto($orden->tipo_envase),
                'capacidad'        => $orden->capacidad ?: '200 L',
                'cantidad'         => null,
                'declaracion'      => 'Se certifica que el lote fue reacondicionado conforme a los procedimientos internos y cumple los requisitos de calidad.',
                'estado'           => 'pendiente',
            ]);

            // 3) ETIQUETA preliminar
            Etiqueta::create([
                'orden_trabajo_id' => $orden->id,
                'fecha_entrega'    => $fecha,
                'proveedor'        => 'Berny Rodriguez',
                'empresa'          => 'RECICLAJE DE ENVASES INDUSTRIALES',
                'codigo_ot'        => $cod['ot'],
                'numero_lote'      => $cod['lote'],
                'calibre'          => Etiqueta::formatoCalibre($data['calibre_mm'] ?? null),
            ]);

            // 4) DESPACHO
            $gerente = Personal::where('puesto', 'gerente')->where('activo', true)->value('nombre');

            return Despacho::create([
                'codigo'            => $codD['codigo'],
                'numero'            => $codD['registro'],
                'secuencia'         => $nDesp,
                'numero_viaje'      => $viaje,
                'orden_trabajo_id'  => $orden->id,
                'fecha'             => $fecha,
                'factura'           => $data['factura'],
                'orden_compra'      => $data['orden_compra'],
                'cliente'           => $data['cliente'],
                'contacto'          => $data['contacto'] ?? null,
                'telefono'          => $data['telefono'] ?? null,
                'direccion_entrega' => $data['direccion_entrega'] ?? null,
                'transportista'     => $data['transportista'] ?? null,
                'conductor'         => $data['conductor'] ?? null,
                'placa'             => $data['placa'] ?? null,
                // Firmas: gerente y chofer automáticos; cliente (quien recibe) se pide al crear.
                'firma_reciclaje'   => $gerente,
                'firma_chofer'      => $data['conductor'] ?? null,
                'firma_cliente'     => $data['recibe_cliente'] ?? null,
                'estado'            => 'parcial',
            ]);
        });

        return redirect()->route('despachos.show', $despacho)
            ->with('ok', 'Despacho creado. Se generaron la Orden de Trabajo, el Certificado y la Etiqueta.');
    }

    public function show(Despacho $despacho)
    {
        $despacho->load('ordenTrabajo.certificados', 'ordenTrabajo.etiquetas');
        return view('despachos.show', compact('despacho'));
    }

    /** LLENAR: solo la hoja 2 (verificación, cantidad, firmas, estado). Hoja 1 en vista. */
    public function llenar(Despacho $despacho)
    {
        $despacho->load('ordenTrabajo');
        return view('despachos.llenar', compact('despacho'));
    }

    /** EDITAR: acceso total a todos los campos. */
    public function edit(Despacho $despacho)
    {
        $despacho->load('ordenTrabajo');
        return view('despachos.edit', [
            'despacho' => $despacho,
            'clientes' => Cliente::where('activo', true)->orderBy('nombre')->get(),
            'choferes' => Personal::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Despacho $despacho)
    {
        $data = $request->validate([
            'numero_viaje'      => 'nullable|integer|min:1',
            'fecha'             => 'nullable|date',
            'hora_salida'       => 'nullable',
            'factura'           => 'nullable|string',
            'orden_compra'      => 'nullable|string',
            'cliente'           => 'nullable|string',
            'contacto'          => 'nullable|string',
            'telefono'          => 'nullable|string',
            'direccion_entrega' => 'nullable|string',
            'transportista'     => 'nullable|string',
            'placa'             => 'nullable|string',
            'conductor'         => 'nullable|string',
            'cantidad'          => 'nullable|integer',
            'firma_reciclaje'   => 'nullable|string',
            'firma_cliente'     => 'nullable|string',
            'firma_chofer'      => 'nullable|string',
            'estado'            => 'required|in:parcial,completo',
        ]);
        $cantidad = $data['cantidad'] ?? null;
        unset($data['cantidad']);

        // Guardrail: no se puede TERMINAR sin cantidad.
        $cantidadFinal = $cantidad ?? optional($despacho->ordenTrabajo)->cantidad;
        if ($data['estado'] === 'completo' && ($cantidadFinal === null || $cantidadFinal === '')) {
            return back()
                ->withErrors(['cantidad' => 'Para marcar el despacho como TERMINADO, primero ingresá la cantidad.'])
                ->withInput();
        }

        $data['verificacion']    = $request->input('verificacion', []);
        $data['doc_certificado'] = $request->boolean('doc_certificado');

        DB::transaction(function () use ($despacho, $data, $cantidad, $request) {
            $despacho->update($data);

            $orden = $despacho->ordenTrabajo;
            if ($orden) {
                // Si cambian viaje o fecha, se recalculan los códigos de toda la cadena.
                if ($request->filled('numero_viaje') || $request->filled('fecha')) {
                    $orden->numero_viaje = $despacho->numero_viaje ?? $orden->numero_viaje;
                    $orden->fecha        = $despacho->fecha ?? $orden->fecha;
                    $orden->save();
                    $orden->actualizarCodigos();
                    $despacho->actualizarRegistro();
                }

                // La cantidad se carga a la OT y al Certificado.
                if ($cantidad !== null) {
                    $orden->update(['cantidad' => $cantidad]);
                    $orden->certificados()->update(['cantidad' => $cantidad]);
                }

                // Al terminar el despacho, el certificado y la OT quedan finalizados.
                if ($despacho->estado === 'completo') {
                    $orden->certificados()->update(['estado' => 'emitido']);
                    $orden->update(['estado' => 'finalizada']);
                }
            }
        });

        return redirect()->route('despachos.show', $despacho)->with('ok', 'Despacho actualizado.');
    }

    public function destroy(Despacho $despacho)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $despacho->delete();
        return redirect()->route('despachos.index')->with('ok', 'Despacho eliminado.');
    }

    /** Exporta los despachos a CSV (se abre en Excel). Respeta la búsqueda. */
    public function exportar(Request $request)
    {
        $despachos = Despacho::with('ordenTrabajo')
            ->when($request->q, function ($qy) use ($request) {
                $t = '%' . $request->q . '%';
                $qy->where(fn ($w) => $w->where('numero', 'like', $t)->orWhere('codigo', 'like', $t)->orWhere('cliente', 'like', $t)->orWhere('factura', 'like', $t));
            })
            ->when($request->estado, fn ($qy) => $qy->where('estado', $request->estado))
            ->orderByDesc('id')->get();

        $callback = function () use ($despachos) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8 para Excel
            fputcsv($out, ['Registro', 'Código', 'Viaje', 'Fecha', 'Cliente', 'Factura', 'Orden compra', 'OT', 'Lote', 'Transportista', 'Conductor', 'Placa', 'Cantidad', 'Estado']);
            foreach ($despachos as $d) {
                fputcsv($out, [
                    $d->numero, $d->codigo, $d->numero_viaje,
                    optional($d->fecha)->format('d/m/Y'),
                    $d->cliente, $d->factura, $d->orden_compra,
                    $d->ordenTrabajo->numero ?? '', $d->ordenTrabajo->codigo_lote ?? '',
                    $d->transportista, $d->conductor, $d->placa,
                    $d->ordenTrabajo->cantidad ?? '',
                    $d->estado === 'completo' ? 'Terminado' : 'En ruta',
                ]);
            }
            fclose($out);
        };

        return response()->streamDownload($callback, 'despachos-' . date('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
