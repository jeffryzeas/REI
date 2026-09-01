<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $clientes = Cliente::query()->when($request->q, fn($qy)=>$qy->where('nombre','like','%'.$request->q.'%')->orWhere('telefono','like','%'.$request->q.'%'))->orderBy('nombre')->paginate(20)->withQueryString();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create', ['cliente' => new Cliente(['activo' => true])]);
    }

    public function store(Request $request)
    {
        Cliente::create($this->validar($request));
        return redirect()->route('clientes.index')->with('ok', 'Cliente guardado.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $cliente->update($this->validar($request));
        return redirect()->route('clientes.index')->with('ok', 'Cliente actualizado.');
    }

    public function destroy(Cliente $cliente)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $enUso = \App\Models\Despacho::where('cliente', $cliente->nombre)->exists()
              || \App\Models\OrdenTrabajo::where('cliente', $cliente->nombre)->exists();
        if ($enUso) {
            return back()->with('error', 'No se puede eliminar: el cliente ya está usado en despachos u órdenes.');
        }
        $cliente->delete();
        return redirect()->route('clientes.index')->with('ok', 'Cliente eliminado.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'nombre'    => 'required|string|max:255',
            'contacto'  => 'nullable|string|max:255',
            'telefono'  => 'nullable|string|max:50',
            'email'     => 'nullable|email|max:255',
            'direccion' => 'nullable|string|max:255',
            'notas'     => 'nullable|string',
            'activo'    => 'nullable|boolean',
        ]);
        $data['activo'] = $request->boolean('activo');
        return $data;
    }
}
