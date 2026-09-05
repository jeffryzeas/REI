<?php

namespace App\Http\Controllers;

use App\Models\Solvente;
use App\Models\Pintura;
use App\Models\PinturaGasto;
use App\Models\Insumo;
use App\Models\Desecho;
use App\Models\PichingaMovimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $mes = $request->filled('mes') ? $request->mes : now()->format('Y-m');
        [$anio, $numMes] = array_pad(explode('-', $mes), 2, null);

        // Solventes: total, consumido, disponible por estañón
        $solventes = Solvente::orderBy('nombre')->get()->map(fn ($s) => [
            'codigo'    => $s->codigo,
            'nombre'    => $s->nombre,
            'tipo'      => Solvente::tipos()[$s->tipo] ?? $s->tipo,
            'total'     => (float) $s->galones_total,
            'consumido' => $s->consumido(),
            'disponible'=> $s->disponible(),
            'lavados'   => $s->estanonesLavados(),
            'estado'    => $s->estado,
        ]);

        // Pintura: disponible + gasto del mes
        $pinturas = Pintura::orderBy('nombre')->get()->map(function ($p) use ($anio, $numMes) {
            $gastoMes = $p->gastos()->whereYear('fecha', $anio)->whereMonth('fecha', $numMes)->sum('cubetas');
            $pintMes  = $p->gastos()->whereYear('fecha', $anio)->whereMonth('fecha', $numMes)->sum('estanones_pintados');
            return [
                'codigo'    => $p->codigo,
                'nombre'    => $p->nombre,
                'disponible'=> $p->disponible(),
                'gasto_mes' => (float) $gastoMes,
                'pint_mes'  => (int) $pintMes,
            ];
        });

        // Insumos: stock actual
        $insumos = Insumo::orderBy('nombre')->get()->map(fn ($i) => [
            'codigo'  => $i->codigo,
            'nombre'  => $i->nombre,
            'categoria'=> Insumo::categorias()[$i->categoria] ?? $i->categoria,
            'stock'   => $i->stock(),
            'unidad'  => $i->unidad,
            'alerta'  => $i->porAgotarse(),
        ]);

        // Desechos del mes
        $desechosMes = Desecho::whereYear('fecha', $anio)->whereMonth('fecha', $numMes)->get();
        $pesoDesechos = (float) $desechosMes->sum('peso');

        // Pichingas lavadas del mes por tipo
        $pichingas = PichingaMovimiento::where('movimiento', 'lavada')
            ->whereYear('fecha', $anio)->whereMonth('fecha', $numMes)
            ->selectRaw('tipo, sum(cantidad) as total')->groupBy('tipo')->orderByDesc('total')->get();

        return view('reportes.index', compact('mes', 'solventes', 'pinturas', 'insumos', 'desechosMes', 'pesoDesechos', 'pichingas'));
    }
}
