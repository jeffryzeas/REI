<?php

namespace App\Http\Controllers;

use App\Models\PichingaMovimiento;
use App\Models\PichingaTipo;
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

        // Inventario por tipo (histórico): lavadas - salidas
        $inventario = PichingaMovimiento::selectRaw("tipo,
                sum(case when movimiento = 'lavada' then cantidad else 0 end) as lavadas,
                sum(case when movimiento = 'salida' then cantidad else 0 end) as salidas")
            ->groupBy('tipo')->orderBy('tipo')->get();

        $sms = $this->armarSms4($fecha, $request->responsable);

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

    private function armarSms4($fecha, ?string $responsable): string
    {
        $q = PichingaMovimiento::whereDate('fecha', $fecha->format('Y-m-d'))->where('movimiento', 'lavada');
        if ($responsable) {
            $q->where('responsable', $responsable);
        }
        $items = $q->get();

        $l = [];
        $l[] = '📝 *' . mb_strtoupper($responsable ?: 'PICHINGAS LAVADAS') . '*';
        $l[] = '';
        $l[] = '📊 *Pichingas Lavadas (' . $fecha->format('d/m/Y') . ')*';
        $l[] = '';

        $porTipo = $items->groupBy('tipo');
        $total = 0;
        foreach ($porTipo as $tipo => $g) {
            $suma = (int) $g->sum('cantidad');
            $total += $suma;
            $l[] = ' * *' . $tipo . ':* ' . $suma . ' unidades';
        }
        if ($porTipo->isEmpty()) {
            $l[] = ' * Sin pichingas lavadas.';
        }

        $l[] = '';
        $l[] = '🧮 *Total de pichingas lavadas:* ' . $total . ' unidades';

        return implode("\n", $l);
    }
}
