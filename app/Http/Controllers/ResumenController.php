<?php

namespace App\Http\Controllers;

use App\Models\Pintura;
use App\Models\PinturaGasto;
use App\Models\Solvente;
use App\Models\SolventeConsumo;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ResumenController extends Controller
{
    public function index(Request $request)
    {
        $fecha = $request->filled('fecha') ? Carbon::parse($request->fecha) : now();
        $f = $fecha->format('Y-m-d');

        // Pintura: disponible total + gastos del día
        $dispPintura = Pintura::where('estado', 'activo')->get()->sum(fn ($p) => $p->disponible());
        $gastosPintura = PinturaGasto::with('pintura')->whereDate('fecha', $f)->get();

        // Thinner (diluir/varios): consumos del día
        $thinnerDia = SolventeConsumo::with('solvente')->whereDate('fecha', $f)
            ->whereHas('solvente', fn ($q) => $q->where('tipo', 'thinner'))->get();

        // Lavado: consumos del día (solventes para lavar)
        $lavadoDia = SolventeConsumo::with('solvente')->whereDate('fecha', $f)
            ->whereHas('solvente', fn ($q) => $q->where('proposito', 'lavar'))->get();

        $sms = $this->armarSms($fecha, $dispPintura, $gastosPintura, $thinnerDia, $lavadoDia);

        return view('resumen.dia', compact('fecha', 'dispPintura', 'gastosPintura', 'thinnerDia', 'lavadoDia', 'sms'));
    }

    private function armarSms($fecha, $dispPintura, $gastosPintura, $thinnerDia, $lavadoDia): string
    {
        $n = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
        $l = [];

        $l[] = '🎨 *Pintura*';
        $l[] = '*Disponible: ' . $n($dispPintura) . ' cubetas.*';
        if ($gastosPintura->count()) {
            foreach ($gastosPintura as $g) {
                $det = $g->estanones_pintados ? ' (' . $g->estanones_pintados . ' est pintados' . ($g->color ? ' ' . mb_strtoupper($g->color) : '') . ')' : '';
                $l[] = '• Gasto del día: ' . $n($g->cubetas) . ' cubetas' . $det . '.';
            }
        } else {
            $l[] = '• Gasto del día: 0 cubetas.';
        }
        $l[] = '';

        $l[] = '🛢️ *Consumo de Thinner*';
        if ($thinnerDia->count()) {
            foreach ($thinnerDia as $c) {
                $l[] = '• Gasto de ' . ($c->persona ?? '—') . ': ' . $n($c->galones) . ' galones.';
            }
        } else {
            $l[] = '• Sin consumo de thinner hoy.';
        }
        $l[] = '';

        $l[] = '📋 *Estañones Lavados*';
        if ($lavadoDia->count()) {
            $porPersona = $lavadoDia->groupBy('persona');
            foreach ($porPersona as $persona => $items) {
                $l[] = '• *' . ($persona ?? '—') . ':*';
                $l[] = ' * Lavados hoy: ' . (int) $items->sum('estanones_lavados') . ' est.';
                $l[] = ' * Revisados: ' . (int) $items->sum('revisados') . ' est buenos';
                $l[] = ' * Uso de solvente: ' . $n($items->sum('galones')) . ' galones.';
                $l[] = ' * Pendientes de lavar: ' . (int) ($items->max('pendientes') ?? 0) . ' est.';
            }
        } else {
            $l[] = '• Sin estañones lavados hoy.';
        }

        return implode("\n", $l);
    }
}
