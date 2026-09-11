<?php

namespace App\Support;

use App\Models\Pintura;
use App\Models\PinturaGasto;
use App\Models\Solvente;
use App\Models\SolventeConsumo;
use App\Models\PichingaMovimiento;
use Illuminate\Support\Carbon;

class Sms
{
    private static function n($v): string
    {
        return rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
    }

    /** SMS maestro del día: pintura + thinner + estañones lavados (todos los lavadores). */
    public static function resumenDia(Carbon $fecha): string
    {
        $f = $fecha->format('Y-m-d');
        $l = [];

        // Pintura
        $dispPintura = Pintura::where('estado', 'activo')->get()->sum(fn ($p) => $p->disponible());
        $gastos = PinturaGasto::whereDate('fecha', $f)->get();
        $l[] = '🎨 *Pintura*';
        $l[] = '*Disponible: ' . self::n($dispPintura) . ' cubetas.*';
        if ($gastos->count()) {
            foreach ($gastos as $g) {
                $det = $g->estanones_pintados ? ' (' . $g->estanones_pintados . ' est pintados' . ($g->color ? ' ' . mb_strtoupper($g->color) : '') . ')' : '';
                $l[] = '• Gasto del día: ' . self::n($g->cubetas) . ' cubetas' . $det . '.';
            }
        } else {
            $l[] = '• Gasto del día: 0 cubetas.';
        }
        $l[] = '';

        // Thinner
        $thinner = SolventeConsumo::whereDate('fecha', $f)->whereHas('solvente', fn ($q) => $q->where('tipo', 'thinner'))->get();
        $l[] = '🛢️ *Consumo de Thinner*';
        if ($thinner->count()) {
            foreach ($thinner as $c) {
                $l[] = '• Gasto de ' . ($c->persona ?? '—') . ': ' . self::n($c->galones) . ' galones.';
            }
        } else {
            $l[] = '• Sin consumo de thinner hoy.';
        }
        $l[] = '';

        // Estañones lavados — SIEMPRE los lavadores REALES (los que registraron lavado),
        // NO los que solo agarraron solvente para uso vario/diario.
        $l[] = '📋 *Estañones Lavados*';
        $lavadores = SolventeConsumo::whereHas('solvente', fn ($q) => $q->where('proposito', 'lavar'))
            ->where('uso_vario', false)
            ->where(function ($w) {
                $w->whereNotNull('estanones_lavados')->orWhereNotNull('revisados')->orWhereNotNull('pendientes');
            })
            ->whereNotNull('persona')->distinct()->orderBy('persona')->pluck('persona');

        if ($lavadores->isEmpty()) {
            $l[] = '• (Aún no hay lavadores registrados)';
        }
        foreach ($lavadores as $lav) {
            $hoy = SolventeConsumo::whereDate('fecha', $f)->where('persona', $lav)
                ->where('uso_vario', false)
                ->whereHas('solvente', fn ($q) => $q->where('proposito', 'lavar'))->get();
            $ultPend = SolventeConsumo::where('persona', $lav)
                ->whereHas('solvente', fn ($q) => $q->where('proposito', 'lavar'))
                ->where('uso_vario', false)
                ->whereNotNull('pendientes')->orderByDesc('fecha')->orderByDesc('id')->value('pendientes');

            $l[] = '• *' . $lav . ':*';
            $l[] = ' * Lavados hoy: ' . (int) $hoy->sum('estanones_lavados') . ' est.';
            $l[] = ' * Revisados: ' . (int) $hoy->sum('revisados') . ' est buenos';
            $l[] = ' * Uso de solvente: ' . self::n($hoy->sum('galones')) . ' galones.';
            $l[] = ' * Pendientes de lavar: ' . (int) ($ultPend ?? 0) . ' est.';
        }

        return implode("\n", $l);
    }

    /** SMS de pichingas: movimientos del día + historial de inventario + total. */
    public static function pichingas(Carbon $fecha, ?string $responsable = null): string
    {
        $f = $fecha->format('Y-m-d');

        // Si no se eligió responsable pero TODO el día es de una sola persona, se usa esa.
        if (! $responsable) {
            $delDia = PichingaMovimiento::whereDate('fecha', $f)->where('movimiento', 'lavada')
                ->whereNotNull('responsable')->distinct()->pluck('responsable');
            if ($delDia->count() === 1) {
                $responsable = $delDia->first();
            }
        }

        $l = [];
        $l[] = '📝 *' . mb_strtoupper($responsable ?: 'PICHINGAS LAVADAS') . '*';
        $l[] = '';
        $l[] = '📊 *Pichingas Lavadas (' . $fecha->format('d/m/Y') . ')*';

        // Responsable(s) que lavaron ese día (para que el jefe sepa quién fue).
        $quienes = PichingaMovimiento::whereDate('fecha', $f)->where('movimiento', 'lavada')
            ->whereNotNull('responsable');
        if ($responsable) {
            $quienes->where('responsable', $responsable);
        }
        $quienes = $quienes->distinct()->orderBy('responsable')->pluck('responsable');
        if ($quienes->isNotEmpty()) {
            $l[] = '👤 *Responsable:* ' . $quienes->implode(', ');
        }
        $l[] = '';

        // Movimientos del día (lo que se hizo hoy, cuente o no al inventario)
        $hoy = PichingaMovimiento::whereDate('fecha', $f)->where('movimiento', 'lavada');
        if ($responsable) {
            $hoy->where('responsable', $responsable);
        }
        $hoy = $hoy->orderByDesc('cuenta')->get();
        foreach ($hoy as $m) {
            $l[] = $m->cantidad . ' ' . $m->tipo . '.';
        }

        $l[] = '';
        $l[] = '************';
        $l[] = '';

        // Historial de inventario (SOLO lo que cuenta): lavadas - salidas por tipo
        $inv = PichingaMovimiento::where('cuenta', true)
            ->selectRaw("tipo, sum(case when movimiento = 'lavada' then cantidad else 0 end) - sum(case when movimiento = 'salida' then cantidad else 0 end) as total")
            ->groupBy('tipo')->orderBy('tipo')->get();

        $total = 0;
        foreach ($inv as $i) {
            $t = (int) $i->total;
            $total += $t;
            $l[] = ' * *' . $i->tipo . ':* ' . $t . ' unidades';
        }

        $l[] = '';
        $l[] = '🧮 *Total de pichingas lavadas:* ' . $total . ' unidades';

        return implode("\n", $l);
    }
}
