<?php

namespace App\Http\Controllers;

use App\Models\Boleta;
use App\Models\Cliente;
use App\Models\Personal;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BoletaController extends Controller
{
    public function index(Request $request)
    {
        [$desde, $hasta, $mesFiltro] = $this->rango($request);
        $request->validate(['q' => 'nullable|string|max:120']);

        $query = $this->consultaFiltrada($request, $desde, $hasta);
        $totalBoletas = (clone $query)->count();
        $boletas = $query->orderByDesc('fecha')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('boletas.index', compact('boletas', 'desde', 'hasta', 'mesFiltro', 'totalBoletas'));
    }

    /** Reporte histórico: una boleta mixta puede contar como entrada y como salida. */
    public function reporte(Request $request)
    {
        [$desde, $hasta, $mesFiltro] = $this->rango($request);
        $request->validate([
            'proveedor' => 'nullable|string|max:255',
            'q' => 'nullable|string|max:120',
        ]);

        $base = $this->consultaFiltrada($request, $desde, $hasta);
        $todos = (clone $base)->orderBy('fecha')->orderBy('id')->get();
        [$resumen, $porProveedor] = $this->resumenBoletas($todos);

        $boletas = (clone $base)->orderByDesc('fecha')->orderByDesc('id')->paginate(25)->withQueryString();
        $proveedores = Proveedor::query()->orderBy('nombre')->pluck('nombre');

        return view('boletas.reporte', compact(
            'boletas', 'porProveedor', 'proveedores', 'resumen', 'desde', 'hasta', 'mesFiltro'
        ));
    }

    /** PDF vertical del reporte filtrado de boletas. */
    public function reportePdf(Request $request)
    {
        [$desde, $hasta] = $this->rango($request);
        $request->validate([
            'proveedor' => 'nullable|string|max:255',
            'q' => 'nullable|string|max:120',
        ]);

        $base = $this->consultaFiltrada($request, $desde, $hasta);
        $boletas = (clone $base)->orderBy('fecha')->orderBy('id')->get();
        [$resumen, $porProveedor] = $this->resumenBoletas($boletas);

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8', 'format' => 'A4', 'default_font' => 'dejavusans',
            'margin_top' => 12, 'margin_bottom' => 12, 'margin_left' => 11, 'margin_right' => 11,
        ]);
        $mpdf->SetTitle('Reporte de boletas ' . $desde . ' a ' . $hasta);
        $mpdf->WriteHTML(view('pdf.informe_boletas', compact(
            'boletas', 'porProveedor', 'resumen', 'desde', 'hasta'
        ))->render());

        $nombre = 'reporte-boletas-' . $desde . '-a-' . $hasta . '.pdf';
        return response($mpdf->Output($nombre, \Mpdf\Output\Destination::STRING_RETURN))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $nombre . '"');
    }

    public function create()
    {
        $boleta = new Boleta(['numero' => Boleta::siguienteNumero(), 'fecha' => now()]);
        return view('boletas.create', array_merge(compact('boleta'), $this->catalogosBoleta($boleta)));
    }

    public function store(Request $request)
    {
        [$data, $detalles] = $this->prepararDatos($request);
        $data['detalles'] = $detalles;
        Boleta::create($data);

        return redirect()->route('boletas.index')->with('ok', 'Boleta registrada correctamente.');
    }

    public function show(Boleta $boleta)
    {
        return view('boletas.show', compact('boleta'));
    }

    /** Vista invisible de captura con loading; la descarga ocurre sin abandonar la pantalla actual. */
    public function pdf(Boleta $boleta)
    {
        return view('boletas.pdf_capture', compact('boleta'));
    }

    /**
     * Construye el PDF individual directamente con el JPG capturado.
     * Se usa A4 vertical y, si existen muchas filas extras, se divide en varias páginas.
     */
    public function pdfImagen(Request $request, Boleta $boleta)
    {
        $request->validate(['imagen' => 'required|file|mimes:jpg,jpeg|max:15360']);

        $jpeg = file_get_contents($request->file('imagen')->getRealPath());
        $info = @getimagesizefromstring($jpeg);
        if (! $info || empty($info[0]) || empty($info[1]) || ($info['mime'] ?? '') !== 'image/jpeg') {
            abort(422, 'La captura recibida no es una imagen JPG válida.');
        }

        $imgW = (int) $info[0];
        $imgH = (int) $info[1];
        if ($imgW < 100 || $imgH < 100 || strlen($jpeg) < 1000) {
            abort(422, 'La captura de la boleta está vacía o incompleta.');
        }

        // Carta (Letter) vertical en puntos PDF (8.5 x 11 pulgadas).
        $pageW = 612.0;
        $pageH = 792.0;
        $margin = 14.1732; // 5 mm
        $usableW = $pageW - ($margin * 2);
        $usableH = $pageH - ($margin * 2);

        // En vertical priorizamos llenar el ancho. Si la boleta es alta, se reparte por páginas.
        $scale = $usableW / $imgW;
        $drawW = $usableW;
        $drawH = $imgH * $scale;
        $paginas = max(1, (int) ceil($drawH / $usableH));
        $x = $margin;
        $topY = $pageH - $margin - $drawH;

        $fmt = static fn (float $n): string => rtrim(rtrim(number_format($n, 3, '.', ''), '0'), '.');
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        $addObject = static function (int $numero, string $contenido) use (&$pdf, &$offsets): void {
            $offsets[$numero] = strlen($pdf);
            $pdf .= $numero . " 0 obj\n" . $contenido . "\nendobj\n";
        };

        $pageObjectNums = [];
        $contentObjectNums = [];
        for ($i = 0; $i < $paginas; $i++) {
            $pageObjectNums[] = 4 + ($i * 2);
            $contentObjectNums[] = 5 + ($i * 2);
        }

        $addObject(1, '<< /Type /Catalog /Pages 2 0 R >>');
        $kids = implode(' ', array_map(fn ($n) => $n . ' 0 R', $pageObjectNums));
        $addObject(2, '<< /Type /Pages /Kids [' . $kids . '] /Count ' . $paginas . ' >>');
        $addObject(3,
            '<< /Type /XObject /Subtype /Image /Width ' . $imgW . ' /Height ' . $imgH
            . ' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ' . strlen($jpeg)
            . ">>\nstream\n" . $jpeg . "\nendstream"
        );

        foreach ($pageObjectNums as $i => $pageObj) {
            $contentObj = $contentObjectNums[$i];
            $addObject($pageObj,
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . $fmt($pageW) . ' ' . $fmt($pageH) . '] '
                . '/Resources << /XObject << /Im0 3 0 R >> /ProcSet [/PDF /ImageC] >> /Contents ' . $contentObj . ' 0 R >>'
            );

            if ($paginas === 1) {
                // Pegado arriba de la hoja.
                $y = $pageH - $margin - $drawH;
            } else {
                $y = $topY + ($i * $usableH);
            }

            $content = "q\n"
                . $fmt($margin) . ' ' . $fmt($margin) . ' ' . $fmt($usableW) . ' ' . $fmt($usableH) . " re W n\n"
                . $fmt($drawW) . ' 0 0 ' . $fmt($drawH) . ' ' . $fmt($x) . ' ' . $fmt($y) . " cm\n"
                . "/Im0 Do\nQ\n";
            $addObject($contentObj, '<< /Length ' . strlen($content) . ">>\nstream\n" . $content . 'endstream');
        }

        $maxObject = max(array_merge([1, 2, 3], $pageObjectNums, $contentObjectNums));
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . ($maxObject + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= $maxObject; $i++) {
            $pdf .= isset($offsets[$i]) ? sprintf('%010d 00000 n ', $offsets[$i]) . "\n" : "0000000000 00000 f \n";
        }
        $pdf .= "trailer\n<< /Size " . ($maxObject + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xref . "\n%%EOF\n";

        $nombre = 'boleta-' . preg_replace('/[^A-Za-z0-9_-]/', '-', $boleta->numero) . '.pdf';
        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $nombre . '"')
            ->header('Content-Length', (string) strlen($pdf))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function edit(Boleta $boleta)
    {
        return view('boletas.edit', array_merge(compact('boleta'), $this->catalogosBoleta($boleta)));
    }

    public function update(Request $request, Boleta $boleta)
    {
        [$data, $detalles] = $this->prepararDatos($request, $boleta);
        $data['detalles'] = $detalles;
        $boleta->update($data);

        return redirect()->route('boletas.show', $boleta)->with('ok', 'Boleta actualizada.');
    }

    public function destroy(Boleta $boleta)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $boleta->delete();
        return redirect()->route('boletas.index')->with('ok', 'Boleta eliminada.');
    }

    private function prepararDatos(Request $request, ?Boleta $boleta = null): array
    {
        $id = $boleta?->id;
        $request->validate([
            'numero' => ['required', 'string', 'max:20', Rule::unique('boletas', 'numero')->ignore($id)],
            'fecha' => 'required|date',
            'nombre_tipo' => 'required|in:cliente,proveedor',
            'nombre_id' => 'required|integer',
            'direccion' => 'nullable|string|max:255',
            'responsable' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string|max:1000',
            'firma_reciclaje_personal_id' => 'required|integer|exists:personal,id',
            'firma_cliente_tipo' => 'required|in:cliente,proveedor,otro',
            'firma_cliente_id' => 'nullable|integer',
            'firma_cliente_otro_nombre' => 'nullable|string|max:255',
            'firma_cliente_otro_cedula' => 'nullable|string|max:80',
            'item' => 'nullable|array|max:80',
            'item.*' => ['nullable', 'string', 'max:150', Rule::in(Boleta::tiposEnvase())],
            'cant' => 'nullable|array|max:80',
            'cant.*' => 'nullable|integer|min:1|max:999999',
            'entrega' => 'nullable|array|max:80',
            'entrega.*' => 'nullable|boolean',
            'recoleccion' => 'nullable|array|max:80',
            'recoleccion.*' => 'nullable|boolean',
            'peso' => 'nullable|array|max:80',
            'peso.*' => 'nullable|numeric|min:0.01|max:99999999.99',
            'otro' => 'nullable|array|max:80',
            'otro.*' => 'nullable|string|max:150',
        ]);

        [$nombreBoleta, $direccionBoleta] = $this->resolverNombreBoleta($request);
        $persona = Personal::findOrFail((int) $request->firma_reciclaje_personal_id);
        [$firmaClienteNombre, $firmaClienteCedula] = $this->resolverFirmaCliente($request);

        $detalles = $this->armarDetalles($request);
        $this->validarQueTengaDetalle($detalles);

        $hayEntrada = collect($detalles)->contains(fn ($d) => (bool) ($d['recoleccion'] ?? false));
        $haySalida = collect($detalles)->contains(fn ($d) => (bool) ($d['entrega'] ?? false));

        $data = [
            'numero' => trim((string) $request->numero),
            'nombre' => $nombreBoleta,
            'nombre_tipo' => $request->input('nombre_tipo'),
            'nombre_referencia_id' => (int) $request->input('nombre_id'),
            'direccion' => $this->textoDetalle($request->direccion) ?? $direccionBoleta,
            'fecha' => $request->fecha,
            'responsable' => $this->textoDetalle($request->responsable),
            // Campo heredado de la BD. Ya no se usa para la lógica ni reportes.
            'movimiento' => $hayEntrada ? 'entrada' : 'salida',
            'firma_reciclaje_nombre' => $persona->nombre,
            'firma_reciclaje_cedula' => $persona->cedula,
            'firma_cliente_nombre' => $firmaClienteNombre,
            'firma_cliente_cedula' => $firmaClienteCedula,
            'observaciones' => $this->textoDetalle($request->observaciones),
        ];

        if (! $hayEntrada && ! $haySalida) {
            throw ValidationException::withMessages([
                'entrega' => 'Debe marcar Entrega o Recolección en al menos una fila.',
            ]);
        }

        return [$data, $detalles];
    }

    private function resolverNombreBoleta(Request $request): array
    {
        $tipo = $request->input('nombre_tipo');
        $id = (int) $request->input('nombre_id');

        if ($tipo === 'proveedor') {
            $registro = Proveedor::find($id);
            if (! $registro) {
                throw ValidationException::withMessages(['nombre_id' => 'Seleccione un proveedor válido para el nombre de la boleta.']);
            }
            return [$registro->nombre, $registro->direccion];
        }

        $registro = Cliente::find($id);
        if (! $registro) {
            throw ValidationException::withMessages(['nombre_id' => 'Seleccione un cliente válido para el nombre de la boleta.']);
        }

        return [$registro->nombre, $registro->direccion];
    }

    private function resolverFirmaCliente(Request $request): array
    {
        $tipo = $request->firma_cliente_tipo;
        if ($tipo === 'otro') {
            $nombre = $this->textoDetalle($request->firma_cliente_otro_nombre);
            if (! $nombre) {
                throw ValidationException::withMessages(['firma_cliente_otro_nombre' => 'Escriba el nombre de la persona cuando selecciona Otro.']);
            }
            return [$nombre, $this->textoDetalle($request->firma_cliente_otro_cedula)];
        }

        if (! $request->filled('firma_cliente_id')) {
            throw ValidationException::withMessages(['firma_cliente_id' => 'Seleccione el cliente o proveedor que firma.']);
        }

        if ($tipo === 'proveedor') {
            $registro = Proveedor::find($request->firma_cliente_id);
            if (! $registro) throw ValidationException::withMessages(['firma_cliente_id' => 'El proveedor seleccionado no existe.']);
            return [$registro->nombre, $registro->cedula];
        }

        $registro = Cliente::find($request->firma_cliente_id);
        if (! $registro) throw ValidationException::withMessages(['firma_cliente_id' => 'El cliente seleccionado no existe.']);
        return [$registro->contacto ?: $registro->nombre, null];
    }

    /** Guarda filas base y filas extra. Entrega/Recolección son booleanos. */
    private function armarDetalles(Request $request): array
    {
        $items = $request->input('item', []);
        $detalles = [];
        $errores = [];

        foreach ($items as $i => $tipo) {
            $tipo = $this->textoDetalle($tipo);
            if (! $tipo) continue;

            $cant = $request->input("cant.$i");
            $entrega = $request->boolean("entrega.$i");
            $recoleccion = $request->boolean("recoleccion.$i");
            $peso = $request->input("peso.$i");
            $otro = $this->textoDetalle($request->input("otro.$i"));

            $hayDatos = !($cant === null || $cant === '') || $entrega || $recoleccion
                || !($peso === null || $peso === '') || $otro !== null;
            if (! $hayDatos) continue;

            if (! $entrega && ! $recoleccion) {
                $errores["entrega.$i"] = 'En la fila ' . ((int) $i + 1) . ' marque Entrega, Recolección o ambas.';
            }
            if ($cant === null || $cant === '') {
                $errores["cant.$i"] = 'Indique la cantidad de la fila ' . ((int) $i + 1) . '.';
            }

            $detalles[] = [
                'item' => $tipo,
                'cant' => ($cant === null || $cant === '') ? null : (int) $cant,
                'entrega' => $entrega,
                'recoleccion' => $recoleccion,
                'peso' => ($peso === null || $peso === '') ? null : (float) $peso,
                'otro' => $otro,
            ];
        }

        if ($errores) throw ValidationException::withMessages($errores);
        return $detalles;
    }

    private function validarQueTengaDetalle(array $detalles): void
    {
        if ($detalles === []) {
            throw ValidationException::withMessages(['cant' => 'La boleta debe contener al menos una fila con cantidad y operación marcada.']);
        }
    }

    private function textoDetalle($valor): ?string
    {
        if ($valor === null) return null;
        $valor = trim((string) $valor);
        return $valor === '' ? null : $valor;
    }

    private function catalogosBoleta(Boleta $boleta): array
    {
        $proveedores = Proveedor::query()->orderByDesc('activo')->orderBy('nombre')->get(['id','nombre','cedula','direccion','activo']);
        $personal = Personal::query()->orderByDesc('activo')->orderBy('nombre')->get(['id','nombre','cedula','activo']);
        $clientes = Cliente::query()->orderByDesc('activo')->orderBy('nombre')->get(['id','nombre','contacto','activo']);

        $proveedorSeleccionado = null;
        $clienteSeleccionado = null;
        if ($boleta->exists && $boleta->nombre_tipo === 'proveedor' && $boleta->nombre_referencia_id) {
            $proveedorSeleccionado = $boleta->nombre_referencia_id;
        } elseif ($boleta->exists && $boleta->nombre_tipo === 'cliente' && $boleta->nombre_referencia_id) {
            $clienteSeleccionado = $boleta->nombre_referencia_id;
        } else {
            $proveedorSeleccionado = $proveedores->firstWhere('nombre', $boleta->nombre)?->id;
            $clienteSeleccionado = $clientes->firstWhere('nombre', $boleta->nombre)?->id;
            if (! $clienteSeleccionado) {
                $clienteSeleccionado = $clientes->first(fn ($c) => ($c->contacto ?: $c->nombre) === $boleta->nombre)?->id;
            }
        }
        $nombreTipo = $proveedorSeleccionado ? 'proveedor' : 'cliente';
        $nombreIdSeleccionado = $proveedorSeleccionado ?: $clienteSeleccionado;

        $personalSeleccionado = $personal->first(function ($p) use ($boleta) {
            return $p->nombre === $boleta->firma_reciclaje_nombre
                && (!$boleta->firma_reciclaje_cedula || $p->cedula === $boleta->firma_reciclaje_cedula);
        })?->id;

        $firmaClienteTipo = 'otro';
        $firmaClienteId = null;
        if ($boleta->exists && $boleta->firma_cliente_nombre) {
            $prov = $proveedores->first(function ($p) use ($boleta) {
                return $p->nombre === $boleta->firma_cliente_nombre
                    && (!$boleta->firma_cliente_cedula || $p->cedula === $boleta->firma_cliente_cedula);
            });
            if ($prov) {
                $firmaClienteTipo = 'proveedor';
                $firmaClienteId = $prov->id;
            } else {
                $cli = $clientes->first(fn ($c) => ($c->contacto ?: $c->nombre) === $boleta->firma_cliente_nombre);
                if ($cli) {
                    $firmaClienteTipo = 'cliente';
                    $firmaClienteId = $cli->id;
                }
            }
        } elseif (! $boleta->exists) {
            $firmaClienteTipo = 'proveedor';
        }

        return compact(
            'proveedores', 'personal', 'clientes', 'proveedorSeleccionado', 'clienteSeleccionado',
            'nombreTipo', 'nombreIdSeleccionado', 'personalSeleccionado', 'firmaClienteTipo', 'firmaClienteId'
        );
    }

    private function resumenBoletas($boletas): array
    {
        $resumen = [
            'total' => $boletas->count(),
            'entradas' => $boletas->filter(fn (Boleta $b) => $b->tieneEntrada())->count(),
            'salidas' => $boletas->filter(fn (Boleta $b) => $b->tieneSalida())->count(),
            'mixtas' => $boletas->filter(fn (Boleta $b) => $b->tieneEntrada() && $b->tieneSalida())->count(),
        ];

        $porProveedor = $boletas->groupBy(fn ($b) => $b->nombre ?: '—')->map(function ($grupo, $nombre) {
            return (object) [
                'nombre' => $nombre,
                'total' => $grupo->count(),
                'entradas' => $grupo->filter(fn (Boleta $b) => $b->tieneEntrada())->count(),
                'salidas' => $grupo->filter(fn (Boleta $b) => $b->tieneSalida())->count(),
            ];
        })->sortByDesc('total')->values();

        return [$resumen, $porProveedor];
    }

    /** Mes actual por defecto; acepta el filtro antiguo por mes y rango manual. */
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

    private function consultaFiltrada(Request $request, string $desde, string $hasta)
    {
        $busqueda = trim((string) $request->input('q', ''));
        return Boleta::query()
            ->whereBetween('fecha', [$desde, $hasta])
            ->when($busqueda !== '', function ($qy) use ($busqueda) {
                $t = '%' . $busqueda . '%';
                $qy->where(function ($w) use ($t) {
                    $w->where('numero', 'like', $t)
                        ->orWhere('nombre', 'like', $t)
                        ->orWhere('direccion', 'like', $t)
                        ->orWhere('responsable', 'like', $t)
                        ->orWhere('observaciones', 'like', $t);
                });
            })
            ->when($request->filled('proveedor'), fn ($qy) => $qy->where('nombre', $request->proveedor));
    }

}

