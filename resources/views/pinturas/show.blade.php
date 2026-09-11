<x-app-layout title="Pintura">
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <i data-lucide="paint-bucket" class="size-5 text-azul-800"></i>
                <h2 class="text-xl font-bold text-azul-950">{{ $pintura->nombre }}</h2>
                @if($pintura->codigo)<span class="font-mono text-xs text-gray-400">· {{ $pintura->codigo }}</span>@endif
                @if($pintura->porAgotarse())<span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">POR AGOTARSE</span>@endif
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('pinturas.edit', $pintura) }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="pencil" class="size-4"></i> Editar</a>
                <form action="{{ route('pinturas.finalizar', $pintura) }}" method="POST">@csrf<button class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="flag" class="size-4"></i> {{ $pintura->estado === 'finalizado' ? 'Reabrir' : 'Finalizar' }}</button></form>
                <a href="{{ route('pinturas.index') }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm px-3 py-2 rounded-lg"><i data-lucide="arrow-left" class="size-4"></i> Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto" x-data="{ tab: 'resumen' }">
        <div class="flex flex-wrap gap-1 bg-white rounded-xl shadow p-1 mb-6">
            <button @click="tab='resumen'" :class="tab==='resumen' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="gauge" class="size-4"></i> Resumen</button>
            <button @click="tab='entrada'" :class="tab==='entrada' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="plus-circle" class="size-4"></i> Entrada</button>
            <button @click="tab='gasto'" :class="tab==='gasto' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="minus-circle" class="size-4"></i> Gasto del día</button>
            <button @click="tab='historial'" :class="tab==='historial' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="history" class="size-4"></i> Historial</button>
        </div>

        {{-- RESUMEN --}}
        <div x-show="tab==='resumen'" x-cloak class="grid grid-cols-3 gap-4">
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Total entrada</div><div class="text-xl font-bold text-azul-950">{{ rtrim(rtrim(number_format($pintura->cubetas_total,2),'0'),'.') }} cub</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Gastado</div><div class="text-xl font-bold text-amber-600">{{ rtrim(rtrim(number_format($pintura->gastado(),2),'0'),'.') }} cub</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Disponible</div><div class="text-xl font-bold {{ $pintura->porAgotarse() ? 'text-red-600' : 'text-emerald-600' }}">{{ rtrim(rtrim(number_format($pintura->disponible(),2),'0'),'.') }} cub</div></div>
        </div>

        {{-- ENTRADA --}}
        <div x-show="tab==='entrada'" x-cloak class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="plus-circle" class="size-4"></i> Registrar entrada de cubetas</h3>
            <form action="{{ route('pinturas.entrada', $pintura) }}" method="POST" class="grid md:grid-cols-5 gap-3 items-end">
                @csrf
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Cubetas que entran</label><input type="number" step="0.01" name="cubetas" required placeholder="Ej. 5" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <div class="md:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Descripción / procedencia (auditoría)</label><input type="text" name="descripcion" placeholder="Ej. Celco, otra empresa..." class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <button class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Sumar</button>
            </form>
            @if($pintura->entradas->count())
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-xs">
                    <thead><tr class="text-left uppercase text-gray-400 border-b"><th class="py-1 pr-3">Fecha</th><th class="py-1 pr-3">Cubetas</th><th class="py-1 pr-3">Descripción</th></tr></thead>
                    <tbody>
                    @foreach ($pintura->entradas as $en)
                        <tr class="border-b last:border-0"><td class="py-1 pr-3 text-gray-500">{{ optional($en->fecha)->format('d/m/Y') }}</td><td class="py-1 pr-3">{{ rtrim(rtrim(number_format($en->cubetas,2),'0'),'.') }}</td><td class="py-1 pr-3 text-gray-500">{{ $en->descripcion ?? '—' }}</td></tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        {{-- GASTO --}}
        <div x-show="tab==='gasto'" x-cloak class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-4"><i data-lucide="minus-circle" class="size-4"></i> Registrar gasto del día</h3>
            <form action="{{ route('pinturas.gasto', $pintura) }}" method="POST" class="grid md:grid-cols-6 gap-3 items-end">
                @csrf
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Cubetas</label><input type="number" step="0.01" name="cubetas" required placeholder="Ej. 1.5" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Estañones pintados</label><input type="number" name="estanones_pintados" placeholder="Ej. 94" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Color</label><input type="text" name="color" value="{{ $pintura->color }}" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label>
                    <select name="responsable" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"><option value="">—</option>@foreach ($personal as $per)<option value="{{ $per->nombre }}">{{ $per->nombre }}</option>@endforeach</select>
                </div>
                <button class="inline-flex items-center justify-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Agregar</button>
            </form>
        </div>

        {{-- HISTORIAL --}}
        <div x-show="tab==='historial'" x-cloak class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="history" class="size-4"></i> Gastos registrados</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Fecha</th><th class="py-2 pr-3 text-center">Cubetas</th><th class="py-2 pr-3 text-center">Pintados</th><th class="py-2 pr-3">Color</th><th class="py-2 pr-3">Responsable</th><th class="py-2"></th></tr></thead>
                    <tbody>
                    @forelse ($pintura->gastos as $g)
                        <tr class="border-b last:border-0">
                            <td class="py-2 pr-3">{{ optional($g->fecha)->format('d/m/Y') }}</td>
                            <td class="py-2 pr-3 text-center font-semibold">{{ rtrim(rtrim(number_format($g->cubetas,2),'0'),'.') }}</td>
                            <td class="py-2 pr-3 text-center">{{ $g->estanones_pintados ?? '—' }}</td>
                            <td class="py-2 pr-3">{{ $g->color ?? '—' }}</td>
                            <td class="py-2 pr-3">{{ $g->responsable ?? '—' }}</td>
                            <td class="py-2 text-right">@if(auth()->user()->esAdmin())<form action="{{ route('pinturas.gasto.borrar', [$pintura, $g]) }}" method="POST" data-confirm="¿Eliminar gasto?">@csrf @method('DELETE')<button class="text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-3.5"></i></button></form>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-gray-400">Aún no hay gastos.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
