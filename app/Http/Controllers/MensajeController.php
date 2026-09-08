<?php

namespace App\Http\Controllers;

use App\Models\Solvente;
use App\Models\SolventeConsumo;
use App\Models\PichingaMovimiento;
use App\Support\Sms;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MensajeController extends Controller
{
    public function index(Request $request)
    {
        $fecha = $request->filled('fecha') ? Carbon::parse($request->fecha) : now();

        // Solventes activos (cada uno con su SMS de consumo)
        $solventes = Solvente::where('estado', 'activo')->orderBy('nombre')->get();

        // Resumen del día (SMS maestro)
        $smsResumen = Sms::resumenDia($fecha);

        // Pichingas: responsables para elegir + SMS
        $responsables = PichingaMovimiento::query()->select('responsable')->distinct()->whereNotNull('responsable')->orderBy('responsable')->pluck('responsable');
        $smsPichingas = Sms::pichingas($fecha, $request->responsable);

        return view('mensajes.index', compact('fecha', 'solventes', 'smsResumen', 'responsables', 'smsPichingas'));
    }
}
