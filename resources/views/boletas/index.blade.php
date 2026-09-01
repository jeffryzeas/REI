<x-app-layout title="Boletas">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2"><i data-lucide="file-text" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Boletas de Requisición</h2></div>
            <div class="flex items-center gap-2">
                <a href="{{ route('boletas.reporte') }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-4 py-2.5 rounded-lg"><i data-lucide="bar-chart-3" class="size-4"></i> Reporte</a>
                <a href="{{ route('boletas.create') }}" class="inline-flex items-center gap-2 bg-oro-500 hover:bg-oro-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg"><i data-lucide="plus" class="size-4"></i> Nueva boleta</a>
            </div>
        </div>
    </x-slot>
    <div class="bg-white rounded-xl shadow p-6">
        <form method="GET" class="flex flex-wrap items-center gap-2 mb-4">
            <div class="relative flex-1 min-w-[200px]">
                <i data-lucide="search" class="absolute left-3 top-2.5 size-4 text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por N.º o proveedor..." class="w-full rounded-lg border-gray-300 pl-9 text-sm focus:border-azul-600 focus:ring-azul-600">
            </div>
            <input type="month" name="mes" value="{{ request('mes') }}" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
            <select name="movimiento" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
                <option value="">Todos</option>
                <option value="entrada" @selected(request('movimiento')==='entrada')>Entrada</option>
                <option value="salida" @selected(request('movimiento')==='salida')>Salida</option>
            </select>
            <button class="inline-flex items-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="search" class="size-4"></i> Buscar</button>
            @if(request()->hasAny(['q','mes','movimiento']))<a href="{{ route('boletas.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Limpiar</a>@endif
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs uppercase text-gray-500 border-b">
                    <th class="py-2 pr-3">N.°</th><th class="py-2 pr-3">Nombre</th><th class="py-2 pr-3">Fecha</th>
                    <th class="py-2 pr-3">Movimiento</th><th class="py-2">Acciones</th>
                </tr></thead>
                <tbody>
                @forelse ($boletas as $b)
                    <tr class="border-b last:border-0">
                        <td class="py-2.5 pr-3 font-mono text-xs">{{ $b->numero }}</td>
                        <td class="py-2.5 pr-3">{{ $b->nombre ?? '—' }}</td>
                        <td class="py-2.5 pr-3 text-gray-500">{{ optional($b->fecha)->format('d/m/Y') }}</td>
                        <td class="py-2.5 pr-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $b->movimiento === 'entrada' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ ucfirst($b->movimiento) }}</span></td>
                        <td class="py-2.5">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('boletas.show', $b) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-azul-800 hover:text-oro-700"><i data-lucide="eye" class="size-3.5"></i> Ver</a>
                                <a href="{{ route('boletas.edit', $b) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-azul-800"><i data-lucide="pencil" class="size-3.5"></i> Editar</a>
                                @if(auth()->user()->esAdmin())<form action="{{ route('boletas.destroy', $b) }}" method="POST" onsubmit="return confirm('¿Eliminar?')">@csrf @method('DELETE')<button class="inline-flex items-center text-xs font-semibold text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-3.5"></i></button></form>@endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-gray-400">No hay boletas todavía.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $boletas->links() }}</div>
    </div>
</x-app-layout>
