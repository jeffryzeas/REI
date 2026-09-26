<?php

namespace App\Http\Controllers;

use App\Models\PichingaMovimiento;
use App\Models\PichingaTipo;
use App\Support\Sms;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
            'cantidad'    => 'required|integer|min:1',
            'movimiento'  => 'required|in:lavada,salida',
            'responsable' => 'nullable|string|max:255',
            'nota'        => 'nullable|string|max:255',
        ]);
        $data['cuenta'] = $request->boolean('cuenta', true);

        DB::transaction(function () use ($data) {
            if ($data['cuenta']) {
                // El tipo actúa como fila de bloqueo para serializar entradas/salidas del mismo inventario.
                $tipo = PichingaTipo::where('nombre', $data['tipo'])->where('activo', true)->lockForUpdate()->first();
                if (! $tipo) {
                    throw ValidationException::withMessages(['tipo' => 'Seleccione un tipo de pichinga activo del catálogo.']);
                }

                if ($data['movimiento'] === 'salida') {
                    $disp = $this->disponibleTipo($data['tipo']);
                    if ((int) $data['cantidad'] > $disp) {
                        throw ValidationException::withMessages([
                            'cantidad' => 'No hay suficientes pichingas de ese tipo. Disponible: ' . $disp . '.',
                        ]);
                    }
                }
            }

            PichingaMovimiento::create($data);
        });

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

        $error = DB::transaction(function () use ($tipo) {
            $actual = PichingaTipo::whereKey($tipo->id)->lockForUpdate()->firstOrFail();
            if (PichingaMovimiento::where('cuenta', true)->where('tipo', $actual->nombre)->exists()) {
                return 'No se puede eliminar este tipo porque ya tiene movimientos de inventario.';
            }
            $actual->delete();
            return null;
        });

        if ($error) {
            return back()->with('error', $error);
        }
        return back()->with('ok', 'Tipo eliminado.');
    }

    public function destroy(PichingaMovimiento $pichinga)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');

        DB::transaction(function () use ($pichinga) {
            $mov = PichingaMovimiento::whereKey($pichinga->id)->lockForUpdate()->firstOrFail();

            if ($mov->cuenta) {
                PichingaTipo::where('nombre', $mov->tipo)->lockForUpdate()->first();

                // Borrar una entrada (lavada) puede volver negativo el inventario histórico.
                if ($mov->movimiento === 'lavada') {
                    $resultante = $this->disponibleTipo($mov->tipo) - (int) $mov->cantidad;
                    if ($resultante < 0) {
                        throw ValidationException::withMessages([
                            'movimiento' => 'No se puede eliminar esta entrada porque dejaría el inventario negativo.',
                        ]);
                    }
                }
            }

            $mov->delete();
        });

        return back()->with('ok', 'Registro eliminado.');
    }

    private function disponibleTipo(string $tipo): int
    {
        return (int) PichingaMovimiento::where('cuenta', true)->where('tipo', $tipo)
            ->selectRaw("coalesce(sum(case when movimiento='lavada' then cantidad else 0 end),0) - coalesce(sum(case when movimiento='salida' then cantidad else 0 end),0) as t")
            ->value('t');
    }
}
