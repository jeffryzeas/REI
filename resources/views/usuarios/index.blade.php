<x-app-layout title="Usuarios">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2"><i data-lucide="user-cog" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Usuarios</h2></div>
            <a href="{{ route('usuarios.create') }}" class="inline-flex items-center gap-2 bg-oro-500 hover:bg-oro-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg"><i data-lucide="user-plus" class="size-4"></i> Nuevo usuario</a>
        </div>
    </x-slot>
    <div class="bg-white rounded-xl shadow p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Usuario</th><th class="py-2 pr-3">Nombre</th><th class="py-2 pr-3">Rol</th><th class="py-2 pr-3">Módulos</th><th class="py-2 pr-3">Estado</th><th class="py-2">Acciones</th></tr></thead>
                <tbody>
                @forelse ($usuarios as $u)
                    <tr class="border-b last:border-0">
                        <td class="py-2.5 pr-3 font-mono text-xs">{{ $u->username }}</td>
                        <td class="py-2.5 pr-3 font-medium">{{ $u->name }}</td>
                        <td class="py-2.5 pr-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $u->role === 'admin' ? 'bg-azul-50 text-azul-800' : 'bg-gray-100 text-gray-600' }}">{{ $u->role === 'admin' ? 'Administrador' : 'Usuario' }}</span></td>
                        <td class="py-2.5 pr-3 text-xs text-gray-500">{{ $u->role === 'admin' ? 'Todos' : (count($u->permisos ?? []) . ' módulo(s)') }}</td>
                        <td class="py-2.5 pr-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $u->activo ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">{{ $u->activo ? 'Activo' : 'Inactivo' }}</span></td>
                        <td class="py-2.5"><div class="flex items-center gap-3">
                            <a href="{{ route('usuarios.edit', $u) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-azul-800 hover:text-oro-700"><i data-lucide="pencil" class="size-3.5"></i> Editar</a>
                            @if ($u->id !== auth()->id())
                            @if(auth()->user()->esAdmin())<form action="{{ route('usuarios.destroy', $u) }}" method="POST" onsubmit="return confirm('¿Eliminar usuario?')">@csrf @method('DELETE')<button class="inline-flex items-center text-xs font-semibold text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-3.5"></i></button></form>@endif
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-gray-400">No hay usuarios.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $usuarios->links() }}</div>
    </div>
</x-app-layout>
