<?php

namespace App\Http\Controllers;

use App\Models\PichingaMovimiento;
use App\Models\PichingaTipo;
use App\Support\Sms;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PichingaController extends Controller
{
    public function index(Request $request)
    {
        $fecha = $request->filled('fecha') ? Carbon::parse($request->fecha) : now();
        $f = $fecha->format('Y-m-d');

        $movs = PichingaMovimiento::whereDate('fecha', $f)->orderByDesc('id')->get();

        // Inventario por tipo (histórico): lavadas - salidas — SOLO lo que suma (cuenta=true)
        $inventario = PichingaMovimiento::where('cuenta', true)->selectRaw("tipo,
                sum(case when movimiento = 'lavada' then cantidad else 0 end) as lavadas,
                sum(case when movimiento = 'salida' then cantidad else 0 end) as salidas")
            ->groupBy('tipo')->orderBy('tipo')->get();

        $sms = Sms::pichingas($fecha, $request->responsable);

        $personal = Personal::where('activo', true)->orderBy('nombre')->get();
        $responsables = PichingaMovimiento::query()->select('responsable')->distinct()->whereNotNull('responsable')->pluck('responsable');
        $tipos = PichingaTipo::where('activo', true)->orderBy('nombre')->get();

        return view('pichingas.index', compact('fecha', 'movs', 'inventario', 'sms', 'personal', 'responsables', 'tipos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha'       => 'required|date',
            'tipo'        => 'required|string|max:255',
            'cantidad'    => 'required|integer|min:0',
            'movimiento'  => 'required|in:lavada,salida',
            'responsable' => 'nullable|string|max:255',
            'nota'        => 'nullable|string|max:255',
        ]);
        $data['cuenta'] = $request->boolean('cuenta', true);
        PichingaMovimiento::create($data);
        return back()->with('ok', 'Registro guardado.');
    }

    public function agregarTipo(Request $request)
    {
        $data = $request->validate(['nombre' => 'required|string|max:255|unique:pichinga_tipos,nombre']);
        PichingaTipo::create(['nombre' => $data['nombre'], 'activo' => true]);
        return back()->with('ok', 'Tipo de pichinga agregado.');
    }

    public function borrarTipo(PichingaTipo $tipo)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $tipo->delete();
        return back()->with('ok', 'Tipo eliminado.');
    }

    public function destroy(PichingaMovimiento $pichinga)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $pichinga->delete();
        return back()->with('ok', 'Registro eliminado.');
    }

}
