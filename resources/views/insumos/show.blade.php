<x-app-layout title="Insumo">
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <i data-lucide="package-2" class="size-5 text-azul-800"></i>
                <h2 class="text-xl font-bold text-azul-950">{{ $insumo->nombre }}</h2>
                @if($insumo->codigo)<span class="font-mono text-xs text-gray-400">· {{ $insumo->codigo }}</span>@endif
                @if($insumo->porAgotarse())<span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">POR AGOTARSE</span>@endif
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('insumos.edit', $insumo) }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="pencil" class="size-4"></i> Editar</a>
                <a href="{{ route('insumos.index') }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm px-3 py-2 rounded-lg"><i data-lucide="arrow-left" class="size-4"></i> Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto" x-data="{ tab: 'resumen' }">
        <div class="flex flex-wrap gap-1 bg-white rounded-xl shadow p-1 mb-6">
            <button @click="tab='resumen'" :class="tab==='resumen' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="gauge" class="size-4"></i> Resumen</button>
            <button @click="tab='registrar'" :class="tab==='registrar' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="repeat" class="size-4"></i> Registrar movimiento</button>
            <button @click="tab='historial'" :class="tab==='historial' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="history" class="size-4"></i> Historial</button>
        </div>

        {{-- RESUMEN --}}
        <div x-show="tab==='resumen'" x-cloak class="grid grid-cols-3 gap-4">
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Entradas</div><div class="text-xl font-bold text-emerald-600">{{ rtrim(rtrim(number_format($insumo->entradas(),2),'0'),'.') }} {{ $insumo->unidad }}</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Salidas</div><div class="text-xl font-bold text-amber-600">{{ rtrim(rtrim(number_format($insumo->salidas(),2),'0'),'.') }} {{ $insumo->unidad }}</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Stock</div><div class="text-xl font-bold {{ $insumo->porAgotarse() ? 'text-red-600' : 'text-azul-950' }}">{{ rtrim(rtrim(number_format($insumo->stock(),2),'0'),'.') }} {{ $insumo->unidad }}</div></div>
        </div>

        {{-- REGISTRAR --}}
        <div x-show="tab==='registrar'" x-cloak class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-4"><i data-lucide="repeat" class="size-4"></i> Registrar movimiento</h3>
            <form action="{{ route('insumos.movimiento', $insumo) }}" method="POST" class="grid md:grid-cols-5 gap-3 items-end">
                @csrf
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Tipo</label><select name="tipo" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"><option value="entrada">Entrada</option><option value="salida">Salida</option></select></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Cantidad ({{ $insumo->unidad }})</label><input type="number" step="0.01" name="cantidad" required class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label>
                    <select name="responsable" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"><option value="">—</option>@foreach ($personal as $per)<option value="{{ $per->nombre }}">{{ $per->nombre }}</option>@endforeach</select>
                </div>
                <button class="inline-flex items-center justify-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Agregar</button>
            </form>
        </div>

        {{-- HISTORIAL --}}
        <div x-show="tab==='historial'" x-cloak class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="history" class="size-4"></i> Movimientos</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Fecha</th><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3 text-center">Cantidad</th><th class="py-2 pr-3">Responsable</th><th class="py-2"></th></tr></thead>
                    <tbody>
                    @forelse ($insumo->movimientos as $m)
                        <tr class="border-b last:border-0">
                            <td class="py-2 pr-3">{{ optional($m->fecha)->format('d/m/Y') }}</td>
                            <td class="py-2 pr-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $m->tipo === 'entrada' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ ucfirst($m->tipo) }}</span></td>
                            <td class="py-2 pr-3 text-center font-semibold">{{ rtrim(rtrim(number_format($m->cantidad,2),'0'),'.') }}</td>
                            <td class="py-2 pr-3">{{ $m->responsable ?? '—' }}</td>
                            <td class="py-2 text-right">@if(auth()->user()->esAdmin())<form action="{{ route('insumos.movimiento.borrar', [$insumo, $m]) }}" method="POST" data-confirm="¿Eliminar movimiento?">@csrf @method('DELETE')<button class="text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-3.5"></i></button></form>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-gray-400">Sin movimientos.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
