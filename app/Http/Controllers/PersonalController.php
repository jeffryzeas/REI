<?php

namespace App\Http\Controllers;

use App\Models\Personal;
use Illuminate\Http\Request;

class PersonalController extends Controller
{
    public function index(Request $request)
    {
        $personal = Personal::query()->when($request->q, fn($qy)=>$qy->where('nombre','like','%'.$request->q.'%')->orWhere('telefono','like','%'.$request->q.'%'))->orderBy('nombre')->paginate(20)->withQueryString();
        return view('personal.index', compact('personal'));
    }

    public function create()
    {
        return view('personal.create', ['persona' => new Personal(['activo' => true])]);
    }

    public function store(Request $request)
    {
        Personal::create($this->validar($request));
        return redirect()->route('personal.index')->with('ok', 'Personal guardado.');
    }

    public function edit(Personal $persona)
    {
        return view('personal.edit', compact('persona'));
    }

    public function update(Request $request, Personal $persona)
    {
        $persona->update($this->validar($request));
        return redirect()->route('personal.index')->with('ok', 'Personal actualizado.');
    }

    public function destroy(Personal $persona)
    {
        abort_unless(auth()->user()->esAdmin(), 403, 'Solo el administrador puede eliminar.');
        $n = $persona->nombre;
        $enUso = \App\Models\Despacho::where('conductor', $n)->orWhere('transportista', $n)
                ->orWhere('firma_reciclaje', $n)->orWhere('firma_cliente', $n)->orWhere('firma_chofer', $n)->exists()
              || \App\Models\OrdenTrabajo::where('elaboro', $n)->orWhere('reviso', $n)->orWhere('aprobo', $n)->exists();
        if ($enUso) {
            return back()->with('error', 'No se puede eliminar: esta persona ya figura en despachos u órdenes.');
        }
        $persona->delete();
        return redirect()->route('personal.index')->with('ok', 'Personal eliminado.');
    }

    private function validar(Request $request): array
    {
        $data = $request->validate([
            'nombre'   => 'required|string|max:255',
            'cedula'   => 'nullable|string|max:50',
            'puesto'   => 'nullable|in:operario,operador,inspector,supervisor,chofer,gerente,receptor',
            'telefono' => 'nullable|string|max:50',
            'email'    => 'nullable|email|max:255',
            'activo'   => 'nullable|boolean',
        ]);
        $data['activo'] = $request->boolean('activo');
        return $data;
    }
}
