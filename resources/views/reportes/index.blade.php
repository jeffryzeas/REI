<x-app-layout title="Reportes">
    <x-slot name="header">
        <div class="flex items-center gap-2"><i data-lucide="bar-chart-3" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Reportes de inventario</h2></div>
        <p class="text-gray-500 text-sm mt-1">Resumen en pantalla de solventes, pintura, insumos, desechos y pichingas.</p>
    </x-slot>

    <div class="max-w-6xl mx-auto space-y-6">
        <div class="bg-white rounded-xl shadow p-4">
            <form method="GET" class="flex items-end gap-3">
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Mes</label><input type="month" name="mes" value="{{ $mes }}" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <button class="inline-flex items-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="refresh-cw" class="size-4"></i> Ver</button>
            </form>
        </div>

        {{-- Solventes --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="fuel" class="size-4"></i> Solventes (estañones)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Código</th><th class="py-2 pr-3">Nombre</th><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3 text-center">Total</th><th class="py-2 pr-3 text-center">Consumido</th><th class="py-2 pr-3 text-center">Disponible</th><th class="py-2 pr-3 text-center">Lavados</th></tr></thead>
                    <tbody>
                    @forelse ($solventes as $s)
                        <tr class="border-b last:border-0">
                            <td class="py-2 pr-3 font-mono text-xs text-gray-500">{{ $s['codigo'] ?? '—' }}</td>
                            <td class="py-2 pr-3 font-medium">{{ $s['nombre'] }}</td>
                            <td class="py-2 pr-3">{{ $s['tipo'] }}</td>
                            <td class="py-2 pr-3 text-center">{{ rtrim(rtrim(number_format($s['total'],2),'0'),'.') }}</td>
                            <td class="py-2 pr-3 text-center text-amber-600">{{ rtrim(rtrim(number_format($s['consumido'],2),'0'),'.') }}</td>
                            <td class="py-2 pr-3 text-center font-bold {{ $s['disponible'] <= 5 ? 'text-red-600' : 'text-emerald-700' }}">{{ rtrim(rtrim(number_format($s['disponible'],2),'0'),'.') }} @if($s['disponible'] <= 5)<i data-lucide="alert-triangle" class="size-3 inline text-red-600"></i>@endif</td>
                            <td class="py-2 pr-3 text-center">{{ $s['lavados'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-4 text-center text-gray-400">Sin solventes.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pintura --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="paint-bucket" class="size-4"></i> Pintura (gasto del mes)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Código</th><th class="py-2 pr-3">Nombre</th><th class="py-2 pr-3 text-center">Disponible</th><th class="py-2 pr-3 text-center">Gasto mes (cub)</th><th class="py-2 pr-3 text-center">Estañones pintados</th></tr></thead>
                    <tbody>
                    @forelse ($pinturas as $p)
                        <tr class="border-b last:border-0">
                            <td class="py-2 pr-3 font-mono text-xs text-gray-500">{{ $p['codigo'] ?? '—' }}</td>
                            <td class="py-2 pr-3 font-medium">{{ $p['nombre'] }}</td>
                            <td class="py-2 pr-3 text-center font-bold">{{ rtrim(rtrim(number_format($p['disponible'],2),'0'),'.') }}</td>
                            <td class="py-2 pr-3 text-center text-amber-600">{{ rtrim(rtrim(number_format($p['gasto_mes'],2),'0'),'.') }}</td>
                            <td class="py-2 pr-3 text-center">{{ $p['pint_mes'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-gray-400">Sin pinturas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Insumos --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="package-2" class="size-4"></i> Insumos (stock actual)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Código</th><th class="py-2 pr-3">Nombre</th><th class="py-2 pr-3">Categoría</th><th class="py-2 pr-3 text-center">Stock</th></tr></thead>
                    <tbody>
                    @forelse ($insumos as $i)
                        <tr class="border-b last:border-0">
                            <td class="py-2 pr-3 font-mono text-xs text-gray-500">{{ $i['codigo'] ?? '—' }}</td>
                            <td class="py-2 pr-3 font-medium">{{ $i['nombre'] }}</td>
                            <td class="py-2 pr-3">{{ $i['categoria'] }}</td>
                            <td class="py-2 pr-3 text-center font-bold {{ $i['alerta'] ? 'text-red-600' : 'text-emerald-700' }}">{{ rtrim(rtrim(number_format($i['stock'],2),'0'),'.') }} {{ $i['unidad'] }} @if($i['alerta'])<i data-lucide="alert-triangle" class="size-3 inline text-red-600"></i>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-gray-400">Sin insumos.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            {{-- Desechos --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="trash-2" class="size-4"></i> Desechos del mes</h3>
                <div class="text-3xl font-bold text-azul-950 mb-1">{{ rtrim(rtrim(number_format($pesoDesechos,2),'0'),'.') }} kg</div>
                <div class="text-xs text-gray-500">{{ $desechosMes->count() }} registros en el mes</div>
            </div>

            {{-- Pichingas --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="washing-machine" class="size-4"></i> Pichingas lavadas del mes</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3 text-center">Cantidad</th></tr></thead>
                        <tbody>
                        @forelse ($pichingas as $pc)
                            <tr class="border-b last:border-0"><td class="py-2 pr-3">{{ $pc->tipo }}</td><td class="py-2 pr-3 text-center font-bold">{{ (int)$pc->total }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="py-4 text-center text-gray-400">Sin lavados este mes.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
