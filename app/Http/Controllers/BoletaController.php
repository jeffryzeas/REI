<?php

namespace App\Http\Controllers;

use App\Models\Boleta;
use Illuminate\Http\Request;

class BoletaController extends Controller
{
    public function index(Request $request)
    {
        $boletas = Boleta::query()
            ->when($request->q, function ($qy) use ($request) {
                $t = '%' . $request->q . '%';
                $qy->where(fn ($w) => $w->where('numero', 'like', $t)->orWhere('nombre', 'like', $t));
            })
            ->when($request->mes, fn ($qy) => $qy->whereYear('fecha', substr($request->mes, 0, 4))->whereMonth('fecha', substr($request->mes, 5, 2)))
            ->when($request->movimiento, fn ($qy) => $qy->where('movimiento', $request->movimiento))
            ->orderByDesc('id')->paginate(15)->withQueryString();
        return view('boletas.index', compact('boletas'));
    }

    /** Reporte de boletas: general o por proveedor, filtrable por mes. */
    public function reporte(Request $request)
    {
        $base = Boleta::query()
            ->when($request->mes, fn ($qy) => $qy->whereYear('fecha', substr($request->mes, 0, 4))->whereMonth('fecha', substr($request->mes, 5, 2)))
            ->when($request->proveedor, fn ($qy) => $qy->where('nombre', $request->proveedor));

        $boletas = (clone $base)->orderByDesc('fecha')->get();

        // Resumen por proveedor
        $porProveedor = (clone $base)
            ->selectRaw("nombre, count(*) as total, sum(case when movimiento = 'entrada' then 1 else 0 end) as entradas, sum(case when movimiento = 'salida' then 1 else 0 end) as salidas")
            ->groupBy('nombre')->orderByDesc('total')->get();

        $proveedores = Boleta::query()->select('nombre')->distinct()->whereNotNull('nombre')->orderBy('nombre')->pluck('nombre');

        return view('boletas.reporte', compact('boletas', 'porProveedor', 'proveedores'));
    }

    public function create()
    {
        $boleta = new Boleta(['numero' => Boleta::siguienteNumero(), 'fecha' => now()]);
        return view('boletas.create', compact('boleta'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        $data['detalles'] = $this->armarDetalles($request);
        Boleta::create($data);

        return redirect()->route('boletas.index')->with('ok', 'Boleta registrada correctamente.');
    }

    public function show(Boleta $boleta)
    {
        return view('boletas.show', compact('boleta'));
    }

    public function edit(Boleta $boleta)
    {
        return view('boletas.edit', compact('boleta'));
    }

    public function update(Request $request, Boleta $boleta)
    {
        $data = $this->validar($request, $boleta->id);
        $data['detalles'] = $this->armarDetalles($request);
        $boleta->update($data);

        return redirect()->route('boletas.index')->with('ok', 'Boleta actualizada.');
    }

    public function destroy(Boleta $boleta)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $boleta->delete();
        return redirect()->route('boletas.index')->with('ok', 'Boleta eliminada.');
    }

    private function validar(Request $request, $id = null): array
    {
        return $request->validate([
            'numero'       => 'required|string|unique:boletas,numero,' . $id,
            'nombre'       => 'nullable|string',
            'direccion'    => 'nullable|string',
            'fecha'        => 'required|date',
            'responsable'  => 'nullable|string',
            'movimiento'   => 'required|in:entrada,salida',
            'firma_reciclaje_nombre' => 'nullable|string',
            'firma_reciclaje_cedula' => 'nullable|string',
            'firma_cliente_nombre'   => 'nullable|string',
            'firma_cliente_cedula'   => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);
    }

    /** Convierte los inputs del formulario en el arreglo de detalles. */
    private function armarDetalles(Request $request): array
    {
        $detalles = [];
        foreach (Boleta::tiposEnvase() as $i => $tipo) {
            $cant = $request->input("cant.$i");
            if ($cant === null || $cant === '') {
                continue; // solo guardamos filas con cantidad
            }
            $detalles[] = [
                'item'       => $tipo,
                'cant'       => $cant,
                'entrega'    => $request->input("entrega.$i"),
                'recoleccion' => $request->input("recoleccion.$i"),
                'peso'       => $request->input("peso.$i"),
                'otro'       => $request->input("otro.$i"),
            ];
        }
        return $detalles;
    }
}
