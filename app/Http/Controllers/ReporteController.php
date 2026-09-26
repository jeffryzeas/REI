<?php

namespace App\Http\Controllers;

use App\Models\Boleta;
use App\Models\Despacho;
use App\Models\Desecho;
use App\Models\Insumo;
use App\Models\PichingaMovimiento;
use App\Models\Pintura;
use App\Models\Solvente;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        [$desde, $hasta, $mesFiltro] = $this->rango($request);
        $datos = $this->datos($desde, $hasta);

        return view('reportes.index', array_merge($datos, compact('desde', 'hasta', 'mesFiltro')));
    }

    /** Informe general vertical con la misma cabecera gráfica de Despacho. */
    public function pdf(Request $request)
    {
        [$desde, $hasta] = $this->rango($request);
        $datos = $this->datos($desde, $hasta);

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8', 'format' => 'A4', 'default_font' => 'dejavusans',
            'margin_top' => 12, 'margin_bottom' => 12, 'margin_left' => 11, 'margin_right' => 11,
        ]);
        $mpdf->SetTitle('Informe general ' . $desde . ' a ' . $hasta);
        $mpdf->WriteHTML(view('pdf.informe_inventario', array_merge($datos, compact('desde', 'hasta')))->render());

        $nombre = 'informe-general-' . $desde . '-a-' . $hasta . '.pdf';
        return response($mpdf->Output($nombre, \Mpdf\Output\Destination::STRING_RETURN))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $nombre . '"');
    }

    private function datos(string $desde, string $hasta): array
    {
        $solventes = Solvente::orderBy('nombre')->get()->map(function ($s) use ($desde, $hasta) {
            $periodo = $s->consumos()->whereBetween('fecha', [$desde, $hasta])->get();
            return [
                'codigo'             => $s->codigo,
                'nombre'             => $s->nombre,
                'tipo'               => Solvente::tipos()[$s->tipo] ?? $s->tipo,
                'consumido_periodo'  => (float) $periodo->sum('galones'),
                'lavados_periodo'    => (int) $periodo->sum('estanones_lavados'),
                'disponible_actual'  => $s->disponible(),
                'estado'             => $s->estado,
            ];
        });

        $pinturas = Pintura::orderBy('nombre')->get()->map(function ($p) use ($desde, $hasta) {
            $gastos = $p->gastos()->whereBetween('fecha', [$desde, $hasta])->get();
            return [
                'codigo'            => $p->codigo,
                'nombre'            => $p->nombre,
                'disponible_actual' => $p->disponible(),
                'gasto_periodo'     => (float) $gastos->sum('cubetas'),
                'pintados_periodo'  => (int) $gastos->sum('estanones_pintados'),
                'alerta'            => $p->porAgotarse(),
            ];
        });

        $insumos = Insumo::orderBy('nombre')->get()->map(function ($i) use ($desde, $hasta) {
            $movs = $i->movimientos()->whereBetween('fecha', [$desde, $hasta])->get();
            return [
                'codigo'          => $i->codigo,
                'nombre'          => $i->nombre,
                'categoria'       => Insumo::categorias()[$i->categoria] ?? $i->categoria,
                'stock_actual'    => $i->stock(),
                'unidad'          => $i->unidad,
                'entradas_periodo'=> (float) $movs->where('tipo', 'entrada')->sum('cantidad'),
                'salidas_periodo' => (float) $movs->where('tipo', 'salida')->sum('cantidad'),
                'alerta'          => $i->porAgotarse(),
            ];
        });

        $desechosBase = Desecho::whereBetween('fecha', [$desde, $hasta]);
        $pesoDesechos = (float) (clone $desechosBase)->sum('peso');
        $totalDesechos = (clone $desechosBase)->count();
        $desechosPorTipo = (clone $desechosBase)
            ->selectRaw("coalesce(nullif(tipo_residuo,''), 'Sin especificar') as tipo, count(*) as registros, coalesce(sum(peso),0) as peso")
            ->groupBy('tipo_residuo')->orderByDesc('peso')->get();

        $pichingas = PichingaMovimiento::where('cuenta', true)
            ->whereBetween('fecha', [$desde, $hasta])
            ->selectRaw("tipo, sum(case when movimiento='lavada' then cantidad else 0 end) as lavadas, sum(case when movimiento='salida' then cantidad else 0 end) as salidas")
            ->groupBy('tipo')->orderBy('tipo')->get();

        $stockPichingas = PichingaMovimiento::where('cuenta', true)
            ->selectRaw("tipo, sum(case when movimiento='lavada' then cantidad else -cantidad end) as stock")
            ->groupBy('tipo')->pluck('stock', 'tipo');
        $pichingas->each(function ($fila) use ($stockPichingas) {
            $fila->stock_actual = (int) ($stockPichingas[$fila->tipo] ?? 0);
        });

        $boletasBase = Boleta::whereBetween('fecha', [$desde, $hasta]);
        $boletasPeriodo = (clone $boletasBase)->get();
        $boletasResumen = [
            'total' => $boletasPeriodo->count(),
            'entradas' => $boletasPeriodo->filter(fn (Boleta $b) => $b->tieneEntrada())->count(),
            'salidas' => $boletasPeriodo->filter(fn (Boleta $b) => $b->tieneSalida())->count(),
            'mixtas' => $boletasPeriodo->filter(fn (Boleta $b) => $b->tieneEntrada() && $b->tieneSalida())->count(),
        ];
        $boletasRecientes = (clone $boletasBase)->orderByDesc('fecha')->orderByDesc('id')->limit(8)->get();

        $despachosBase = Despacho::whereBetween('fecha', [$desde, $hasta]);
        $despachosResumen = [
            'total' => (clone $despachosBase)->count(),
            'completos' => (clone $despachosBase)->where('estado', 'completo')->count(),
            'parciales' => (clone $despachosBase)->where('estado', 'parcial')->count(),
        ];
        $despachosRecientes = (clone $despachosBase)->with('ordenTrabajo')->orderByDesc('fecha')->orderByDesc('id')->limit(8)->get();

        $resumen = [
            'solvente_disponible' => (float) $solventes->sum('disponible_actual'),
            'solvente_consumido'  => (float) $solventes->sum('consumido_periodo'),
            'pintura_disponible'  => (float) $pinturas->sum('disponible_actual'),
            'pintura_gasto'       => (float) $pinturas->sum('gasto_periodo'),
            'insumos_alerta'      => $insumos->where('alerta', true)->count(),
            'desechos_peso'       => $pesoDesechos,
            'desechos_registros'  => $totalDesechos,
            'pichingas_lavadas'   => (int) $pichingas->sum('lavadas'),
            'boletas'             => $boletasResumen['total'],
            'despachos'           => $despachosResumen['total'],
        ];

        return compact(
            'solventes', 'pinturas', 'insumos', 'pesoDesechos', 'totalDesechos', 'desechosPorTipo',
            'pichingas', 'boletasResumen', 'boletasRecientes', 'despachosResumen', 'despachosRecientes', 'resumen'
        );
    }

    /** Mes actual por defecto; si se usa rango manual, este manda sobre el mes. */
    private function rango(Request $request): array
    {
        $request->validate([
            'mes' => 'nullable|date_format:Y-m',
            'desde' => 'nullable|date',
            'hasta' => 'nullable|date',
        ]);

        if ($request->filled('desde') || $request->filled('hasta')) {
            $desde = $request->filled('desde')
                ? Carbon::parse($request->desde)->toDateString()
                : Carbon::parse($request->hasta)->startOfMonth()->toDateString();
            $hasta = $request->filled('hasta')
                ? Carbon::parse($request->hasta)->toDateString()
                : Carbon::parse($request->desde)->endOfMonth()->toDateString();
            $mesFiltro = '';
        } else {
            $mesFiltro = $request->filled('mes') ? $request->mes : now()->format('Y-m');
            $mes = Carbon::createFromFormat('Y-m', $mesFiltro);
            $desde = $mes->copy()->startOfMonth()->toDateString();
            $hasta = $mes->copy()->endOfMonth()->toDateString();
        }

        if ($desde > $hasta) {
            throw ValidationException::withMessages(['hasta' => 'La fecha final debe ser igual o posterior a la fecha inicial.']);
        }

        return [$desde, $hasta, $mesFiltro];
    }
}
