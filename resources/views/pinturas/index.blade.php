<x-app-layout title="Pintura">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2"><i data-lucide="paint-bucket" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Inventario de Pintura</h2></div>
            <a href="{{ route('pinturas.create') }}" class="inline-flex items-center gap-2 bg-oro-500 hover:bg-oro-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg"><i data-lucide="plus" class="size-4"></i> Nueva pintura</a>
        </div>
    </x-slot>
    <div class="bg-white rounded-xl shadow p-6">
        <form method="GET" class="flex flex-wrap items-center gap-2 mb-4">
            <div class="relative flex-1 min-w-[200px]"><i data-lucide="search" class="absolute left-3 top-2.5 size-4 text-gray-400"></i><input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar pintura..." class="w-full rounded-lg border-gray-300 pl-9 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
            <select name="estado" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"><option value="">Todas</option><option value="activo" @selected(request('estado')==='activo')>Activas</option><option value="finalizado" @selected(request('estado')==='finalizado')>Finalizadas</option></select>
            <button class="inline-flex items-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="search" class="size-4"></i> Buscar</button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Nombre</th><th class="py-2 pr-3">Color</th><th class="py-2 pr-3 text-center">Total</th><th class="py-2 pr-3 text-center">Disponible</th><th class="py-2 pr-3 text-center">Pintados</th><th class="py-2">Acciones</th></tr></thead>
                <tbody>
                @forelse ($pinturas as $p)
                    <tr class="border-b last:border-0">
                        <td class="py-2.5 pr-3 font-medium">{{ $p->nombre }}</td>
                        <td class="py-2.5 pr-3">{{ $p->color ?? '—' }}</td>
                        <td class="py-2.5 pr-3 text-center">{{ rtrim(rtrim(number_format($p->cubetas_total,2),'0'),'.') }} cub</td>
                        <td class="py-2.5 pr-3 text-center font-bold {{ $p->porAgotarse() ? 'text-red-600' : 'text-emerald-700' }}">{{ rtrim(rtrim(number_format($p->disponible(),2),'0'),'.') }} cub @if($p->porAgotarse())<i data-lucide="alert-triangle" class="size-3.5 inline text-red-600"></i>@endif</td>
                        <td class="py-2.5 pr-3 text-center">{{ $p->estanonesPintados() }}</td>
                        <td class="py-2.5"><div class="flex items-center gap-3">
                            <a href="{{ route('pinturas.show', $p) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-azul-800 hover:text-oro-700"><i data-lucide="eye" class="size-3.5"></i> Ver</a>
                            @if(auth()->user()->esAdmin())<form action="{{ route('pinturas.destroy', $p) }}" method="POST" onsubmit="return confirm('¿Eliminar esta pintura y sus gastos?')">@csrf @method('DELETE')<button class="inline-flex items-center text-xs font-semibold text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-3.5"></i></button></form>@endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-gray-400">No hay pinturas registradas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $pinturas->links() }}</div>
    </div>
</x-app-layout>
