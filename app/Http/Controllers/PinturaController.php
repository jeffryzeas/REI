<?php

namespace App\Http\Controllers;

use App\Models\Pintura;
use App\Models\PinturaGasto;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PinturaController extends Controller
{
    public function index(Request $request)
    {
        $pinturas = Pintura::query()
            ->when($request->q, function ($q) use ($request) {
                $buscar = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('nombre', 'like', $buscar)->orWhere('codigo', 'like', $buscar)->orWhere('color', 'like', $buscar));
            })
            ->orderByDesc('id')->paginate(15)->withQueryString();
        return view('pinturas.index', compact('pinturas'));
    }

    public function create()
    {
        $pintura = new Pintura(['cubetas_total' => 0, 'alerta_minima' => 1]);
        return view('pinturas.create', compact('pintura'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        // Pintura es un catálogo permanente de inventario: no se finaliza.
        $data['estado'] = 'activo';

        $pintura = DB::transaction(function () use ($data) {
            $pintura = Pintura::create($data);
            if ((float) $data['cubetas_total'] > 0) {
                $pintura->entradas()->create([
                    'fecha' => now()->toDateString(),
                    'cubetas' => $data['cubetas_total'],
                    'descripcion' => 'Inventario inicial',
                ]);
            }
            return $pintura;
        });

        return redirect()->route('pinturas.show', $pintura)->with('ok', 'Pintura registrada. La cantidad inicial quedó guardada en el historial.');
    }

    public function show(Pintura $pintura, Request $request)
    {
        [$desde, $hasta] = $this->rangoHistorial($request);
        $request->validate(['tipo_historial' => 'nullable|in:todos,entrada,gasto']);
        $tipoHistorial = $request->input('tipo_historial', 'todos');

        $baseEntradas = $pintura->entradas()->reorder()->whereBetween('fecha', [$desde, $hasta]);
        $baseGastos = $pintura->gastos()->reorder()->whereBetween('fecha', [$desde, $hasta]);

        $totalEntradasPeriodo = (float) (clone $baseEntradas)->sum('cubetas');
        $totalGastosPeriodo = (float) (clone $baseGastos)->sum('cubetas');
        $totalPintadosPeriodo = (int) (clone $baseGastos)->sum('estanones_pintados');

        $entradasHistorial = $tipoHistorial !== 'gasto'
            ? $baseEntradas->orderByDesc('fecha')->orderByDesc('id')->paginate(15, ['*'], 'pagina_entradas')->withQueryString()
            : null;
        $gastosHistorial = $tipoHistorial !== 'entrada'
            ? $baseGastos->orderByDesc('fecha')->orderByDesc('id')->paginate(15, ['*'], 'pagina_gastos')->withQueryString()
            : null;

        $personal = Personal::where('activo', true)->orderBy('nombre')->get();
        return view('pinturas.show', compact(
            'pintura', 'personal', 'desde', 'hasta', 'tipoHistorial',
            'entradasHistorial', 'gastosHistorial', 'totalEntradasPeriodo', 'totalGastosPeriodo', 'totalPintadosPeriodo'
        ));
    }

    public function edit(Pintura $pintura)
    {
        return view('pinturas.edit', compact('pintura'));
    }

    public function update(Request $request, Pintura $pintura)
    {
        $data = $this->validar($request);
        // El total no se modifica desde Editar: toda variación de inventario debe dejar una entrada registrada.
        unset($data['cubetas_total']);
        $data['estado'] = 'activo';

        DB::transaction(function () use ($pintura, $data) {
            $actual = Pintura::whereKey($pintura->id)->lockForUpdate()->firstOrFail();
            $actual->update($data);
        });

        return redirect()->route('pinturas.show', $pintura)->with('ok', 'Pintura actualizada. El inventario solo cambia mediante entradas y gastos.');
    }

    public function destroy(Pintura $pintura)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $pintura->delete();
        return redirect()->route('pinturas.index')->with('ok', 'Pintura eliminada.');
    }

    public function agregarEntrada(Request $request, Pintura $pintura)
    {
        $data = $request->validate([
            'fecha'       => 'required|date',
            'cubetas'     => 'required|numeric|gt:0',
            'descripcion' => 'nullable|string|max:255',
            'responsable' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($pintura, $data) {
            $actual = Pintura::whereKey($pintura->id)->lockForUpdate()->firstOrFail();
            $actual->entradas()->create($data);
            $actual->cubetas_total = round((float) $actual->cubetas_total + (float) $data['cubetas'], 2);
            $actual->estado = 'activo';
            $actual->save();
        });

        return back()->with('ok', 'Entrada registrada.');
    }

    public function gasto(Request $request, Pintura $pintura)
    {
        $data = $request->validate([
            'fecha'              => 'required|date',
            'cubetas'            => 'required|numeric|gt:0',
            'estanones_pintados' => 'nullable|integer|min:0',
            'color'              => 'nullable|string|max:255',
            'responsable'        => 'nullable|string|max:255',
            'nota'               => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($pintura, $data) {
            $actual = Pintura::whereKey($pintura->id)->lockForUpdate()->firstOrFail();
            $disponible = $actual->disponible();
            if ((float) $data['cubetas'] > $disponible + 0.001) {
                throw ValidationException::withMessages([
                    'cubetas' => 'No hay suficientes cubetas. Disponible: ' . $this->numero($disponible) . ' cub.',
                ]);
            }

            $guardar = $data;
            $guardar['galones_pintura'] = round((float) $guardar['cubetas'] * PinturaGasto::GAL_PINTURA_POR_CUBETA, 2);
            $guardar['galones_thinner'] = round((float) $guardar['cubetas'] * PinturaGasto::GAL_THINNER_POR_CUBETA, 2);
            $actual->gastos()->create($guardar);
        });

        return back()->with('ok', 'Gasto registrado. Galones calculados automáticamente.');
    }

    public function borrarGasto(Pintura $pintura, PinturaGasto $gasto)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        abort_unless((int) $gasto->pintura_id === (int) $pintura->id, 404);
        $gasto->delete();
        return back()->with('ok', 'Gasto eliminado.');
    }

    /** Informe PDF del historial filtrado (entradas, gastos o ambos). */
    public function pdf(Pintura $pintura, Request $request)
    {
        [$desde, $hasta] = $this->rangoHistorial($request);
        $request->validate(['tipo_historial' => 'nullable|in:todos,entrada,gasto']);
        $tipoHistorial = $request->input('tipo_historial', 'todos');

        $entradas = $tipoHistorial !== 'gasto'
            ? $pintura->entradas()->reorder()->whereBetween('fecha', [$desde, $hasta])->orderBy('fecha')->orderBy('id')->get()
            : collect();
        $gastos = $tipoHistorial !== 'entrada'
            ? $pintura->gastos()->reorder()->whereBetween('fecha', [$desde, $hasta])->orderBy('fecha')->orderBy('id')->get()
            : collect();

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8', 'format' => 'A4', 'default_font' => 'dejavusans',
            'margin_top' => 14, 'margin_bottom' => 14, 'margin_left' => 12, 'margin_right' => 12,
        ]);
        $mpdf->WriteHTML(view('pdf.informe_pintura', compact('pintura', 'entradas', 'gastos', 'desde', 'hasta', 'tipoHistorial'))->render());
        $nombre = 'historial-pintura-' . $pintura->id . '-' . $desde . '-a-' . $hasta . '.pdf';
        return response($mpdf->Output($nombre, \Mpdf\Output\Destination::STRING_RETURN))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $nombre . '"');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'codigo'        => 'nullable|string|max:50',
            'nombre'        => 'required|string|max:255',
            'color'         => 'nullable|string|max:255',
            'cubetas_total' => 'required|numeric|min:0',
            'alerta_minima' => 'required|numeric|min:0',
        ]);
    }

    private function rangoHistorial(Request $request): array
    {
        $request->validate([
            'mes'   => 'nullable|date_format:Y-m',
            'desde' => 'nullable|date',
            'hasta' => 'nullable|date',
        ]);

        if ($request->filled('mes') && ! $request->filled('desde') && ! $request->filled('hasta')) {
            $mes = Carbon::createFromFormat('Y-m', $request->mes);
            return [$mes->copy()->startOfMonth()->toDateString(), $mes->copy()->endOfMonth()->toDateString()];
        }

        $desde = $request->filled('desde') ? Carbon::parse($request->desde)->toDateString() : now()->startOfMonth()->toDateString();
        $hasta = $request->filled('hasta') ? Carbon::parse($request->hasta)->toDateString() : now()->endOfMonth()->toDateString();
        if ($desde > $hasta) {
            throw ValidationException::withMessages(['hasta' => 'La fecha final debe ser igual o posterior a la fecha inicial.']);
        }
        return [$desde, $hasta];
    }

    private function numero(float $valor): string
    {
        return rtrim(rtrim(number_format($valor, 2, '.', ''), '0'), '.');
    }
}
