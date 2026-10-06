<?php

namespace App\Http\Controllers;

use App\Models\Personal;
use App\Models\PichingaMovimiento;
use App\Models\PichingaTipo;
use App\Support\Sms;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PichingaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'fecha' => 'nullable|date',
            'responsable' => 'nullable|string|max:255',
        ]);

        $fecha = $request->filled('fecha') ? Carbon::parse($request->fecha) : now();
        $f = $fecha->format('Y-m-d');

        $movs = PichingaMovimiento::whereDate('fecha', $f)
            ->orderByDesc('id')
            ->get();

        $inventario = $this->inventarioActual();
        $disponiblePorTipo = $inventario->pluck('disponible', 'tipo');

        $resumenDia = [
            'lavadas' => (int) PichingaMovimiento::whereDate('fecha', $f)->where('cuenta', true)->where('movimiento', 'lavada')->sum('cantidad'),
            'salidas' => (int) PichingaMovimiento::whereDate('fecha', $f)->where('cuenta', true)->where('movimiento', 'salida')->sum('cantidad'),
            'informativas' => (int) PichingaMovimiento::whereDate('fecha', $f)->where('cuenta', false)->sum('cantidad'),
            'stock' => (int) $inventario->sum('disponible'),
        ];

        $sms = Sms::pichingas($fecha, $request->responsable);

        $personal = Personal::where('activo', true)->orderBy('nombre')->get();
        $responsables = PichingaMovimiento::query()
            ->select('responsable')->distinct()->whereNotNull('responsable')->where('responsable', '<>', '')
            ->orderBy('responsable')->pluck('responsable');
        $tiposCatalogo = PichingaTipo::orderByDesc('activo')->orderBy('nombre')->get();
        $informativos = $movs->where('cuenta', false)->values();

        return view('pichingas.index', compact(
            'fecha', 'inventario', 'disponiblePorTipo', 'resumenDia', 'sms',
            'personal', 'responsables', 'tiposCatalogo', 'informativos'
        ));
    }

    /** Ficha de un tipo de pichinga: resumen, entrada, salida e historial (igual que solvente/pintura). */
    public function show(PichingaTipo $tipo, Request $request)
    {
        [$desde, $hasta] = $this->rangoFicha($request);

        $todos = PichingaMovimiento::where('cuenta', true)->where('tipo', $tipo->nombre);
        $totales = [
            'lavadas'    => (int) (clone $todos)->where('movimiento', 'lavada')->sum('cantidad'),
            'salidas'    => (int) (clone $todos)->where('movimiento', 'salida')->sum('cantidad'),
            'hoy_lavadas'=> (int) (clone $todos)->where('movimiento', 'lavada')->whereDate('fecha', now()->toDateString())->sum('cantidad'),
            'hoy_salidas'=> (int) (clone $todos)->where('movimiento', 'salida')->whereDate('fecha', now()->toDateString())->sum('cantidad'),
        ];
        $totales['disponible'] = $totales['lavadas'] - $totales['salidas'];

        $periodo = (clone $todos)->whereBetween('fecha', [$desde, $hasta]);
        $totalesPeriodo = [
            'lavadas' => (int) (clone $periodo)->where('movimiento', 'lavada')->sum('cantidad'),
            'salidas' => (int) (clone $periodo)->where('movimiento', 'salida')->sum('cantidad'),
        ];
        $movimientos = $periodo->orderByDesc('fecha')->orderByDesc('id')->paginate(20)->withQueryString();

        $personal = Personal::where('activo', true)->orderBy('nombre')->get();

        return view('pichingas.show', compact('tipo', 'totales', 'totalesPeriodo', 'movimientos', 'desde', 'hasta', 'personal'));
    }

    /** Entrada (lavado) o salida registrada desde la ficha del tipo. */
    public function movimientoTipo(Request $request, PichingaTipo $tipo)
    {
        $data = $request->validate([
            'fecha'       => 'required|date',
            'cantidad'    => 'required|integer|min:1|max:999999',
            'movimiento'  => 'required|in:lavada,salida',
            'responsable' => 'required|string|max:255',
            'nota'        => 'nullable|string|max:255',
        ], [
            'responsable.required' => 'Seleccione la persona responsable del movimiento.',
        ]);
        $data['tipo'] = $tipo->nombre;
        $data['cuenta'] = true;
        $data['nota'] = isset($data['nota']) && trim((string) $data['nota']) !== '' ? trim((string) $data['nota']) : null;

        $this->registrar($data);

        $mensaje = $data['movimiento'] === 'lavada'
            ? 'Entrada registrada: +' . $data['cantidad'] . ' ' . $tipo->nombre . '.'
            : 'Salida registrada: -' . $data['cantidad'] . ' ' . $tipo->nombre . '.';

        return redirect()->route('pichingas.tipo.show', [$tipo, 'tab' => $data['movimiento'] === 'lavada' ? 'entrada' : 'salida'])
            ->with('ok', $mensaje);
    }

    /** Corregir un movimiento desde el historial sin dejar inventario negativo. */
    public function update(Request $request, PichingaMovimiento $pichinga)
    {
        $data = $request->validate([
            'fecha'       => 'required|date',
            'cantidad'    => 'required|integer|min:1|max:999999',
            'responsable' => 'nullable|string|max:255',
            'nota'        => 'nullable|string|max:255',
            'tipo'        => 'nullable|string|max:255',
        ]);
        $data['responsable'] = isset($data['responsable']) && trim((string) $data['responsable']) !== '' ? trim((string) $data['responsable']) : null;
        $data['nota'] = isset($data['nota']) && trim((string) $data['nota']) !== '' ? trim((string) $data['nota']) : null;

        DB::transaction(function () use ($pichinga, $data) {
            $mov = PichingaMovimiento::whereKey($pichinga->id)->lockForUpdate()->firstOrFail();
            $guardar = [
                'fecha' => $data['fecha'],
                'cantidad' => (int) $data['cantidad'],
                'responsable' => $data['responsable'],
                'nota' => $data['nota'],
            ];

            if ($mov->cuenta) {
                if (! $guardar['responsable']) {
                    throw ValidationException::withMessages(['responsable' => 'Seleccione la persona responsable.']);
                }
                PichingaTipo::where('nombre', $mov->tipo)->lockForUpdate()->first();

                $signo = $mov->movimiento === 'lavada' ? 1 : -1;
                $resultante = $this->disponibleTipo($mov->tipo)
                    - $signo * (int) $mov->cantidad
                    + $signo * (int) $guardar['cantidad'];
                if ($resultante < 0) {
                    throw ValidationException::withMessages([
                        'cantidad' => 'Ese cambio dejaría el inventario de "' . $mov->tipo . '" en negativo (' . $resultante . ').',
                    ]);
                }
            } else {
                $descripcion = trim((string) ($data['tipo'] ?? ''));
                if ($descripcion === '') {
                    throw ValidationException::withMessages(['tipo' => 'Escriba la descripción del registro informativo.']);
                }
                $guardar['tipo'] = $descripcion;
            }

            $mov->update($guardar);
        });

        return redirect()->to($this->volver($request))->with('ok', 'Movimiento corregido. El inventario se recalculó.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha'       => 'required|date',
            'tipo'        => 'required|string|max:255',
            'cantidad'    => 'required|integer|min:1|max:999999',
            'movimiento'  => 'required|in:lavada,salida',
            'responsable' => 'nullable|string|max:255',
            'nota'        => 'nullable|string|max:255',
            'cuenta'      => 'nullable|boolean',
        ]);

        $data['cuenta'] = $request->boolean('cuenta', true);
        $data['tipo'] = trim($data['tipo']);
        $data['responsable'] = isset($data['responsable']) ? trim((string) $data['responsable']) : null;
        $data['nota'] = isset($data['nota']) ? trim((string) $data['nota']) : null;
        if ($data['responsable'] === '') $data['responsable'] = null;
        if ($data['nota'] === '') $data['nota'] = null;

        if ($data['cuenta'] && ! $data['responsable']) {
            throw ValidationException::withMessages([
                'responsable' => 'Seleccione la persona responsable del movimiento de inventario.',
            ]);
        }

        $this->registrar($data);

        $mensaje = ! $data['cuenta']
            ? 'Registro informativo guardado. No modifica el inventario.'
            : ($data['movimiento'] === 'lavada' ? 'Lavado registrado. El stock aumentó correctamente.' : 'Salida registrada. El stock fue descontado.');

        return redirect()->route('pichingas.index', ['fecha' => $data['fecha'], 'tab' => $data['cuenta'] ? 'inventario' : 'informativos'])->with('ok', $mensaje);
    }

    public function historial(Request $request)
    {
        [$desde, $hasta, $mesFiltro] = $this->rango($request);
        $this->validarFiltrosHistorial($request);

        $base = $this->consultaHistorial($request, $desde, $hasta);
        $resumen = $this->resumenHistorial($base);
        $movimientos = (clone $base)->orderByDesc('fecha')->orderByDesc('id')->paginate(30)->withQueryString();

        $tipos = PichingaMovimiento::query()->select('tipo')->distinct()->orderBy('tipo')->pluck('tipo');
        $responsables = PichingaMovimiento::query()->select('responsable')->distinct()
            ->whereNotNull('responsable')->where('responsable', '<>', '')
            ->orderBy('responsable')->pluck('responsable');

        $personal = Personal::where('activo', true)->orderBy('nombre')->get();

        return view('pichingas.historial', compact(
            'movimientos', 'resumen', 'desde', 'hasta', 'mesFiltro', 'tipos', 'responsables', 'personal'
        ));
    }

    public function pdf(Request $request)
    {
        [$desde, $hasta] = $this->rango($request);
        $this->validarFiltrosHistorial($request);

        $base = $this->consultaHistorial($request, $desde, $hasta);
        $resumen = $this->resumenHistorial($base);
        $movimientos = (clone $base)->orderBy('fecha')->orderBy('id')->get()->values();
        $inventario = $this->inventarioActual()->values();

        /*
         * mPDF puede producir hojas vacías cuando una vista grande mezcla
         * @page, tablas largas y saltos automáticos. Aquí no se deja que
         * pagine por su cuenta: cada hoja se crea explícitamente.
         */
        $paginas = collect();

        // Para informes pequeños, todo cabe en una sola hoja.
        if ($movimientos->count() <= 8 && $inventario->count() <= 8) {
            $paginas->push([
                'movimientos' => $movimientos,
                'inventario' => $inventario,
                'mostrar_resumen' => true,
            ]);
        } else {
            if ($movimientos->isEmpty()) {
                $paginas->push([
                    'movimientos' => collect(),
                    'inventario' => collect(),
                    'mostrar_resumen' => true,
                ]);
            } else {
                foreach ($movimientos->chunk(8) as $indice => $chunk) {
                    $paginas->push([
                        'movimientos' => $chunk->values(),
                        'inventario' => collect(),
                        'mostrar_resumen' => $indice === 0,
                    ]);
                }
            }

            foreach ($inventario->chunk(15) as $chunk) {
                $paginas->push([
                    'movimientos' => collect(),
                    'inventario' => $chunk->values(),
                    'mostrar_resumen' => false,
                ]);
            }
        }

        if ($paginas->isEmpty()) {
            $paginas->push([
                'movimientos' => collect(),
                'inventario' => collect(),
                'mostrar_resumen' => true,
            ]);
        }

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'default_font' => 'dejavusans',
            'margin_top' => 8,
            'margin_bottom' => 10,
            'margin_left' => 9,
            'margin_right' => 9,
        ]);

        $mpdf->SetAutoPageBreak(false, 0);
        $mpdf->SetTitle('Historial de lavado de pichingas ' . $desde . ' a ' . $hasta);
        $mpdf->AliasNbPages();
        $mpdf->SetHTMLFooter('<div style="text-align:right;color:#64748b;font-size:8px;padding-right:2mm;">Página {PAGENO} de {nbpg}</div>');

        $css = view('pdf.informe_pichingas_estilos')->render();
        $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);

        $totalPaginas = $paginas->count();
        foreach ($paginas as $indice => $pagina) {
            if ($indice > 0) {
                $mpdf->AddPage('P');
            }

            $numeroPagina = $indice + 1;
            $mpdf->WriteHTML(view('pdf.informe_pichingas_pagina', compact(
                'pagina', 'resumen', 'desde', 'hasta', 'numeroPagina', 'totalPaginas'
            ))->render(), \Mpdf\HTMLParserMode::HTML_BODY);
        }

        $nombre = 'lavado-pichingas-' . $desde . '-a-' . $hasta . '.pdf';
        return response($mpdf->Output($nombre, \Mpdf\Output\Destination::STRING_RETURN))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $nombre . '"')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function agregarTipo(Request $request)
    {
        $data = $request->validate(['nombre' => 'required|string|max:255']);
        $nombre = trim($data['nombre']);
        if ($nombre === '') {
            throw ValidationException::withMessages(['nombre' => 'Escriba el nombre del tipo.']);
        }

        $existente = PichingaTipo::whereRaw('LOWER(nombre) = LOWER(?)', [$nombre])->first();
        if ($existente) {
            if ($existente->activo) {
                throw ValidationException::withMessages(['nombre' => 'Ese tipo ya existe.']);
            }
            $existente->update(['activo' => true]);
            return back()->with('ok', 'Tipo reactivado correctamente.');
        }

        PichingaTipo::create(['nombre' => $nombre, 'activo' => true]);
        return back()->with('ok', 'Tipo de pichinga agregado.');
    }


    public function actualizarTipo(Request $request, PichingaTipo $tipo)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede editar tipos.');

        $data = $request->validate(['nombre' => 'required|string|max:255']);
        $nombre = trim($data['nombre']);
        if ($nombre === '') {
            throw ValidationException::withMessages(['nombre' => 'Escriba el nombre del tipo.']);
        }

        $duplicado = PichingaTipo::where('id', '<>', $tipo->id)
            ->whereRaw('LOWER(nombre) = LOWER(?)', [$nombre])
            ->exists();
        if ($duplicado) {
            throw ValidationException::withMessages(['nombre' => 'Ya existe otro tipo con ese nombre.']);
        }

        DB::transaction(function () use ($tipo, $nombre) {
            $actual = PichingaTipo::whereKey($tipo->id)->lockForUpdate()->firstOrFail();
            $anterior = $actual->nombre;

            if ($anterior !== $nombre) {
                // Los movimientos guardan el nombre del tipo. Al renombrarlo también se
                // actualiza su historial para que inventario, reportes y SMS sigan unidos.
                PichingaMovimiento::where('tipo', $anterior)->update(['tipo' => $nombre]);
                $actual->update(['nombre' => $nombre]);
            }
        });

        return back()->with('ok', 'Tipo actualizado correctamente.');
    }

    public function estadoTipo(PichingaTipo $tipo)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede cambiar el estado.');

        if ($tipo->activo) {
            $disponible = $this->disponibleTipo($tipo->nombre);
            if ($disponible > 0) {
                return back()->with('error', 'No se puede desactivar este tipo porque todavía tiene ' . $disponible . ' unidad(es) disponibles. Registre las salidas primero.');
            }
            $tipo->update(['activo' => false]);
            return back()->with('ok', 'Tipo marcado como inactivo.');
        }

        $tipo->update(['activo' => true]);
        return back()->with('ok', 'Tipo reactivado.');
    }

    public function borrarTipo(PichingaTipo $tipo)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');

        $error = DB::transaction(function () use ($tipo) {
            $actual = PichingaTipo::whereKey($tipo->id)->lockForUpdate()->firstOrFail();
            $disponible = $this->disponibleTipo($actual->nombre);

            // El catálogo sí se puede eliminar aunque exista historial. Los movimientos
            // históricos se conservan intactos. Solo se bloquea si todavía hay stock real.
            if ($disponible !== 0) {
                return 'No se puede eliminar este tipo porque todavía tiene ' . $disponible . ' unidad(es) disponibles. Registre la salida antes de eliminarlo.';
            }

            $actual->delete();
            return null;
        });

        if ($error) return back()->with('error', $error);
        return back()->with('ok', 'Tipo eliminado del catálogo. El historial anterior se conserva.');
    }

    public function destroy(Request $request, PichingaMovimiento $pichinga)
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
                            'movimiento' => 'No se puede eliminar este lavado porque dejaría el inventario negativo.',
                        ]);
                    }
                }
            }

            $mov->delete();
        });

        return redirect()->to($this->volver($request))->with('ok', 'Registro eliminado. El inventario se recalculó.');
    }

    /** Guarda un movimiento validando catálogo y stock dentro de una transacción. */
    private function registrar(array $data): void
    {
        DB::transaction(function () use ($data) {
            if ($data['cuenta']) {
                // La fila del catálogo serializa entradas/salidas del mismo tipo.
                $tipo = PichingaTipo::where('nombre', $data['tipo'])->lockForUpdate()->first();
                if (! $tipo) {
                    throw ValidationException::withMessages(['tipo' => 'Seleccione un tipo de pichinga del catálogo.']);
                }
                if ($data['movimiento'] === 'lavada' && ! $tipo->activo) {
                    throw ValidationException::withMessages(['tipo' => 'Ese tipo está inactivo y no admite nuevos lavados.']);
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
    }

    private function volver(Request $request): string
    {
        $url = (string) $request->input('volver', '');
        return ($url !== '' && str_starts_with($url, url('/'))) ? $url : url()->previous();
    }

    /** Rango de la ficha: mes actual por defecto. */
    private function rangoFicha(Request $request): array
    {
        $request->validate(['desde' => 'nullable|date', 'hasta' => 'nullable|date']);
        $desde = $request->filled('desde') ? Carbon::parse($request->desde)->toDateString() : now()->startOfMonth()->toDateString();
        $hasta = $request->filled('hasta') ? Carbon::parse($request->hasta)->toDateString() : now()->endOfMonth()->toDateString();
        if ($desde > $hasta) {
            throw ValidationException::withMessages(['hasta' => 'La fecha final debe ser igual o posterior a la fecha inicial.']);
        }
        return [$desde, $hasta];
    }

    private function inventarioActual()
    {
        $agregados = PichingaMovimiento::where('cuenta', true)
            ->selectRaw("tipo,
                coalesce(sum(case when movimiento = 'lavada' then cantidad else 0 end),0) as lavadas,
                coalesce(sum(case when movimiento = 'salida' then cantidad else 0 end),0) as salidas")
            ->groupBy('tipo')->get()->keyBy('tipo');

        $catalogo = PichingaTipo::orderByDesc('activo')->orderBy('nombre')->get();
        $resultado = collect();

        foreach ($catalogo as $tipo) {
            $a = $agregados->get($tipo->nombre);
            $lavadas = (int) ($a->lavadas ?? 0);
            $salidas = (int) ($a->salidas ?? 0);
            $resultado->push((object) [
                'tipo' => $tipo->nombre,
                'lavadas' => $lavadas,
                'salidas' => $salidas,
                'disponible' => $lavadas - $salidas,
                'activo' => (bool) $tipo->activo,
            ]);
        }

        foreach ($agregados as $nombre => $a) {
            if ($catalogo->contains('nombre', $nombre)) continue;
            $lavadas = (int) $a->lavadas;
            $salidas = (int) $a->salidas;
            $disponible = $lavadas - $salidas;

            // Si el tipo fue eliminado del catálogo y ya no tiene existencia, queda solo
            // en el historial; no debe reaparecer como un tipo actual del inventario.
            if ($disponible === 0) continue;

            $resultado->push((object) [
                'tipo' => $nombre,
                'lavadas' => $lavadas,
                'salidas' => $salidas,
                'disponible' => $disponible,
                'activo' => false,
            ]);
        }

        return $resultado->sortBy('tipo', SORT_NATURAL | SORT_FLAG_CASE)->values();
    }

    private function disponibleTipo(string $tipo): int
    {
        return (int) PichingaMovimiento::where('cuenta', true)->where('tipo', $tipo)
            ->selectRaw("coalesce(sum(case when movimiento='lavada' then cantidad else 0 end),0) - coalesce(sum(case when movimiento='salida' then cantidad else 0 end),0) as t")
            ->value('t');
    }

    private function validarFiltrosHistorial(Request $request): void
    {
        $request->validate([
            'q' => 'nullable|string|max:120',
            'tipo' => 'nullable|string|max:255',
            'movimiento' => 'nullable|in:lavada,salida',
            'clase' => 'nullable|in:inventario,informativo',
            'responsable' => 'nullable|string|max:255',
        ]);
    }

    private function consultaHistorial(Request $request, string $desde, string $hasta)
    {
        $q = trim((string) $request->input('q', ''));
        return PichingaMovimiento::query()
            ->whereBetween('fecha', [$desde, $hasta])
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . $q . '%';
                $query->where(function ($w) use ($like) {
                    $w->where('tipo', 'like', $like)
                        ->orWhere('responsable', 'like', $like)
                        ->orWhere('nota', 'like', $like);
                });
            })
            ->when($request->filled('tipo'), fn ($query) => $query->where('tipo', $request->tipo))
            ->when($request->filled('movimiento'), fn ($query) => $query->where('movimiento', $request->movimiento))
            ->when($request->filled('responsable'), fn ($query) => $query->where('responsable', $request->responsable))
            ->when($request->input('clase') === 'inventario', fn ($query) => $query->where('cuenta', true))
            ->when($request->input('clase') === 'informativo', fn ($query) => $query->where('cuenta', false));
    }

    private function resumenHistorial($base): array
    {
        return [
            'registros' => (clone $base)->count(),
            'lavadas' => (int) (clone $base)->where('cuenta', true)->where('movimiento', 'lavada')->sum('cantidad'),
            'salidas' => (int) (clone $base)->where('cuenta', true)->where('movimiento', 'salida')->sum('cantidad'),
            'informativas' => (int) (clone $base)->where('cuenta', false)->sum('cantidad'),
        ];
    }

    /** Mes actual por defecto; también admite un rango manual. */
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
