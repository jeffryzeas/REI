<x-app-layout title="Reporte de Boletas">
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-2"><i data-lucide="bar-chart-3" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Reporte de Boletas</h2></div>
            <a href="{{ route('boletas.index') }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm px-4 py-2 rounded-lg"><i data-lucide="arrow-left" class="size-4"></i> Volver</a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow p-6">
            <form method="GET" class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Mes</label>
                    <input type="month" name="mes" value="{{ request('mes') }}" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Proveedor</label>
                    <select name="proveedor" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
                        <option value="">Todos</option>
                        @foreach ($proveedores as $prov)<option value="{{ $prov }}" @selected(request('proveedor') === $prov)>{{ $prov }}</option>@endforeach
                    </select>
                </div>
                <button class="inline-flex items-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="filter" class="size-4"></i> Filtrar</button>
                @if(request()->hasAny(['mes','proveedor']))<a href="{{ route('boletas.reporte') }}" class="text-sm text-gray-500 hover:text-gray-700">Limpiar</a>@endif
            </form>
        </div>

        {{-- Resumen por proveedor --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-sm font-bold uppercase text-azul-800 mb-3">Resumen por proveedor</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Proveedor</th><th class="py-2 pr-3 text-center">Total</th><th class="py-2 pr-3 text-center">Entradas</th><th class="py-2 pr-3 text-center">Salidas</th></tr></thead>
                    <tbody>
                    @forelse ($porProveedor as $r)
                        <tr class="border-b last:border-0">
                            <td class="py-2 pr-3 font-medium">{{ $r->nombre ?? '—' }}</td>
                            <td class="py-2 pr-3 text-center font-bold">{{ $r->total }}</td>
                            <td class="py-2 pr-3 text-center text-emerald-700">{{ $r->entradas }}</td>
                            <td class="py-2 pr-3 text-center text-amber-700">{{ $r->salidas }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-gray-400">Sin datos para el filtro elegido.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Detalle --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-sm font-bold uppercase text-azul-800 mb-3">Detalle ({{ $boletas->count() }} boletas)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">N.º</th><th class="py-2 pr-3">Proveedor</th><th class="py-2 pr-3">Fecha</th><th class="py-2 pr-3">Movimiento</th></tr></thead>
                    <tbody>
                    @forelse ($boletas as $b)
                        <tr class="border-b last:border-0">
                            <td class="py-2 pr-3 font-mono text-xs">{{ $b->numero }}</td>
                            <td class="py-2 pr-3">{{ $b->nombre ?? '—' }}</td>
                            <td class="py-2 pr-3 text-gray-500">{{ optional($b->fecha)->format('d/m/Y') }}</td>
                            <td class="py-2 pr-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $b->movimiento === 'entrada' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ ucfirst($b->movimiento) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-gray-400">Sin boletas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
