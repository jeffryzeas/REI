<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $proveedores = Proveedor::query()->when($request->q, fn($qy)=>$qy->where('nombre','like','%'.$request->q.'%')->orWhere('telefono','like','%'.$request->q.'%'))->orderBy('nombre')->paginate(20)->withQueryString();
        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create', ['proveedor' => new Proveedor(['activo' => true])]);
    }

    public function store(Request $request)
    {
        Proveedor::create($this->validar($request));
        return redirect()->route('proveedores.index')->with('ok', 'Proveedor guardado.');
    }

    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $proveedor->update($this->validar($request));
        return redirect()->route('proveedores.index')->with('ok', 'Proveedor actualizado.');
    }

    public function destroy(Proveedor $proveedor)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $proveedor->delete();
        return redirect()->route('proveedores.index')->with('ok', 'Proveedor eliminado.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'nombre'    => 'required|string|max:255',
            'cedula'    => 'nullable|string|max:50',
            'telefono'  => 'nullable|string|max:50',
            'email'     => 'nullable|email|max:255',
            'direccion' => 'nullable|string|max:255',
            'tipo'      => 'nullable|in:metal,plastico,mixto',
            'notas'     => 'nullable|string',
            'activo'    => 'nullable|boolean',
        ]);
        $data['activo'] = $request->boolean('activo');
        return $data;
    }
}
