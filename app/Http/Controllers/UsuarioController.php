<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('name')->paginate(20);
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $usuario = new User(['role' => 'user', 'activo' => true, 'permisos' => []]);
        return view('usuarios.create', compact('usuario'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email'    => 'nullable|email|max:255',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,user',
            'activo'   => 'nullable|boolean',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['activo']   = $request->boolean('activo');
        $data['permisos'] = $this->permisos($request);

        User::create($data);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario creado.');
    }

    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($usuario->id)],
            'email'    => 'nullable|email|max:255',
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,user',
            'activo'   => 'nullable|boolean',
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['activo']   = $request->boolean('activo');
        $data['permisos'] = $this->permisos($request);

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado.');
    }

    public function destroy(User $usuario)
    {
        if ($usuario->id === auth()->id()) {
            return back()->with('ok', 'No podés eliminar tu propio usuario.');
        }
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('ok', 'Usuario eliminado.');
    }

    private function permisos(Request $request): array
    {
        $enviados = (array) $request->input('permisos', []);
        return array_values(array_intersect(array_keys(User::MODULOS), $enviados));
    }
}
