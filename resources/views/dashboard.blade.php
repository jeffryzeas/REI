<x-app-layout title="Panel">
    <x-slot name="header">
        <div class="flex items-end justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-xl font-bold text-azul-950">Panel · Sistema de Trazabilidad</h2>
                <p class="text-gray-500 text-sm">{{ ucfirst(now()->translatedFormat('l d \d\e F, Y')) }}</p>
            </div>
            <a href="{{ route('despachos.create') }}"
               class="inline-flex items-center gap-2 bg-oro-500 hover:bg-oro-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg">
                <i data-lucide="truck" class="size-4"></i> Nuevo Despacho
            </a>
        </div>
    </x-slot>

    {{-- Tarjetas de conteo --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        @php
            $cards = [
                ['Boletas',      $totBoletas,      'boletas.index',      'azul-800',    'file-text'],
                ['Órdenes',      $totOrdenes,      'ordenes.index',      'azul-800',    'clipboard-list'],
                ['Pendientes',   $totPendientes,   'ordenes.index',      'red-500',     'clock'],
                ['Despachos',    $totDespachos,    'despachos.index',    'azul-800',    'truck'],
                ['Certificados', $totCertificados, 'certificados.index', 'emerald-500', 'award'],
                ['Etiquetas',    $totEtiquetas,    'etiquetas.index',    'oro-500',     'tag'],
            ];
        @endphp
        @foreach ($cards as [$titulo, $valor, $ruta, $color, $icono])
            <a href="{{ route($ruta) }}"
               class="bg-white rounded-xl shadow p-5 border-l-4 border-{{ $color }} hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div class="text-xs uppercase font-bold text-gray-500">{{ $titulo }}</div>
                    <i data-lucide="{{ $icono }}" class="size-4 text-{{ $color }}"></i>
                </div>
                <div class="text-3xl font-bold text-azul-950 mt-1">{{ $valor }}</div>
            </a>
        @endforeach
    </div>

    {{-- Accesos rápidos --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <a href="{{ route('despachos.index') }}" class="bg-white rounded-xl shadow p-5 hover:shadow-md transition-shadow flex items-center gap-4">
            <div class="size-12 rounded-xl bg-azul-800/10 flex items-center justify-center shrink-0"><i data-lucide="truck" class="size-5 text-azul-800"></i></div>
            <div><div class="font-semibold text-azul-950">Registro de despacho</div><div class="text-xs text-gray-500">Crear y gestionar despachos</div></div>
        </a>
        <a href="{{ route('ordenes.index') }}" class="bg-white rounded-xl shadow p-5 hover:shadow-md transition-shadow flex items-center gap-4">
            <div class="size-12 rounded-xl bg-oro-500/10 flex items-center justify-center shrink-0"><i data-lucide="clipboard-list" class="size-5 text-oro-700"></i></div>
            <div><div class="font-semibold text-azul-950">Órdenes de trabajo</div><div class="text-xs text-gray-500">Llenar datos del proceso</div></div>
        </a>
        <a href="{{ route('certificados.index') }}" class="bg-white rounded-xl shadow p-5 hover:shadow-md transition-shadow flex items-center gap-4">
            <div class="size-12 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0"><i data-lucide="award" class="size-5 text-emerald-700"></i></div>
            <div><div class="font-semibold text-azul-950">Certificados</div><div class="text-xs text-gray-500">Consultar e imprimir</div></div>
        </a>
    </div>

    {{-- Métricas del despacho --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-5 flex items-center gap-4">
            <div class="size-12 rounded-xl bg-azul-800/10 flex items-center justify-center shrink-0"><i data-lucide="calendar-days" class="size-5 text-azul-800"></i></div>
            <div><div class="text-2xl font-bold text-azul-950">{{ $despMes }}</div><div class="text-xs text-gray-500">Despachos este mes</div></div>
        </div>
        <div class="bg-white rounded-xl shadow p-5 flex items-center gap-4">
            <div class="size-12 rounded-xl bg-amber-500/10 flex items-center justify-center shrink-0"><i data-lucide="truck" class="size-5 text-amber-600"></i></div>
            <div><div class="text-2xl font-bold text-amber-600">{{ $despRuta }}</div><div class="text-xs text-gray-500">En ruta (parcial)</div></div>
        </div>
        <div class="bg-white rounded-xl shadow p-5 flex items-center gap-4">
            <div class="size-12 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0"><i data-lucide="check-circle-2" class="size-5 text-emerald-600"></i></div>
            <div><div class="text-2xl font-bold text-emerald-600">{{ $despTerminados }}</div><div class="text-xs text-gray-500">Terminados</div></div>
        </div>
    </div>

    {{-- Últimos despachos --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold uppercase text-azul-800">Últimos despachos</h3>
            <a href="{{ route('despachos.index') }}" class="text-xs font-semibold text-azul-800 hover:text-oro-700">Ver todos</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs uppercase text-gray-400 border-b"><th class="py-2 pr-3">Registro</th><th class="py-2 pr-3">Cliente</th><th class="py-2 pr-3">Fecha</th><th class="py-2 pr-3">Estado</th><th class="py-2"></th></tr></thead>
                <tbody>
                @forelse ($ultimosDespachos as $d)
                    <tr class="border-b last:border-0">
                        <td class="py-2 pr-3 font-mono text-xs">{{ $d->numero }}</td>
                        <td class="py-2 pr-3">{{ $d->cliente ?? '—' }}</td>
                        <td class="py-2 pr-3 text-gray-500">{{ optional($d->fecha)->format('d/m/Y') }}</td>
                        <td class="py-2 pr-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $d->estado === 'completo' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $d->estado === 'completo' ? 'Terminado' : 'En ruta' }}</span></td>
                        <td class="py-2 text-right"><a href="{{ route('despachos.show', $d) }}" class="text-xs font-semibold text-azul-800 hover:text-oro-700">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-gray-400">Aún no hay despachos.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Inventarios (módulos nuevos) --}}
    <h3 class="text-sm font-bold uppercase text-azul-800 mb-3">Inventarios</h3>
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        @php $inv = [
            ['Solventes activos', $invSolventes ?? 0, 'solventes.index', 'fuel', 'azul-800'],
            ['Pinturas activas', $invPinturas ?? 0, 'pinturas.index', 'paint-bucket', 'oro-500'],
            ['Insumos', $invInsumos ?? 0, 'insumos.index', 'package-2', 'emerald-600'],
            ['Desechos (mes)', $invDesechos ?? 0, 'desechos.index', 'trash-2', 'amber-600'],
            ['Pichingas lavadas hoy', $invPichingas ?? 0, 'pichingas.index', 'washing-machine', 'azul-600'],
        ]; @endphp
        @foreach ($inv as $c)
            <a href="{{ route($c[2]) }}" class="bg-white rounded-xl shadow p-4 hover:shadow-md transition flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <i data-lucide="{{ $c[3] }}" class="size-5 text-{{ $c[4] }}"></i>
                    <span class="text-2xl font-bold text-azul-950">{{ $c[1] }}</span>
                </div>
                <div class="text-xs text-gray-500">{{ $c[0] }}</div>
            </a>
        @endforeach
    </div>

    @if(isset($alertas) && $alertas->count())
    <div class="bg-white rounded-xl shadow p-6 mb-6 border-l-4 border-red-400">
        <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-red-600 mb-3"><i data-lucide="alert-triangle" class="size-4"></i> Alertas de inventario ({{ $alertas->count() }})</h3>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($alertas as $a)
                <a href="{{ $a['url'] }}" class="flex items-center gap-3 border border-red-100 bg-red-50/50 rounded-lg p-3 hover:bg-red-50">
                    <i data-lucide="alert-circle" class="size-5 text-red-500 shrink-0"></i>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-azul-950 truncate">{{ $a['nombre'] }} @if($a['codigo'])<span class="font-mono text-xs text-gray-400">· {{ $a['codigo'] }}</span>@endif</div>
                        <div class="text-xs text-gray-500">{{ $a['tipo'] }} · queda <span class="font-bold text-red-600">{{ $a['valor'] }}</span></div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Flujo del proceso --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-sm font-bold uppercase text-azul-800 mb-4">Flujo del proceso</h3>
        <div class="flex flex-wrap items-center gap-2 text-sm">
            @foreach (['Despacho', 'Genera OT + Certificado + Etiqueta', 'Proceso en planta', 'Retorno firmado', 'Cierre', 'Impresión PDF'] as $i => $paso)
                @if ($i > 0)
                    <i data-lucide="chevron-right" class="size-4 text-oro-500"></i>
                @endif
                <span class="px-3 py-1.5 rounded-full bg-azul-50 text-azul-800 border border-azul-100 font-medium">{{ $paso }}</span>
            @endforeach
        </div>
    </div>
</x-app-layout>
