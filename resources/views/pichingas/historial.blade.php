<x-app-layout title="Historial de pichingas">
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-2"><i data-lucide="history" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Historial de Lavado de Pichingas</h2></div>
            <a href="{{ route('pichingas.index') }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm px-4 py-2 rounded-lg"><i data-lucide="arrow-left" class="size-4"></i> Volver</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-5">
        <div class="bg-white rounded-xl shadow p-5">
            <form method="GET" class="grid sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-8 gap-3 items-end">
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Mes</label><input type="month" name="mes" value="{{ $mesFiltro }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Desde</label><input type="date" name="desde" value="{{ request('desde') }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Hasta</label><input type="date" name="hasta" value="{{ request('hasta') }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Tipo</label><select name="tipo" class="w-full rounded-lg border-gray-300 text-sm"><option value="">Todos</option>@foreach($tipos as $t)<option value="{{ $t }}" @selected(request('tipo')===$t)>{{ $t }}</option>@endforeach</select></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Movimiento</label><select name="movimiento" class="w-full rounded-lg border-gray-300 text-sm"><option value="">Todos</option><option value="lavada" @selected(request('movimiento')==='lavada')>Lavado</option><option value="salida" @selected(request('movimiento')==='salida')>Salida</option></select></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Clase</label><select name="clase" class="w-full rounded-lg border-gray-300 text-sm"><option value="">Todas</option><option value="inventario" @selected(request('clase')==='inventario')>Inventario</option><option value="informativo" @selected(request('clase')==='informativo')>Informativo</option></select></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label><select name="responsable" class="w-full rounded-lg border-gray-300 text-sm"><option value="">Todos</option>@foreach($responsables as $r)<option value="{{ $r }}" @selected(request('responsable')===$r)>{{ $r }}</option>@endforeach</select></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Buscar</label><input type="text" name="q" value="{{ request('q') }}" placeholder="Tipo, nota..." class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div class="sm:col-span-2 lg:col-span-4 xl:col-span-8 flex flex-wrap gap-2">
                    <button class="inline-flex items-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="filter" class="size-4"></i> Aplicar filtros</button>
                    <a href="{{ route('pichingas.historial') }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm px-4 py-2 rounded-lg"><i data-lucide="rotate-ccw" class="size-4"></i> Mes actual</a>
                    <a href="{{ route('pichingas.pdf', request()->query()) }}" target="_blank" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="file-text" class="size-4"></i> PDF</a>
                </div>
            </form>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl shadow p-5"><div class="text-xs uppercase text-gray-400 font-semibold">Registros</div><div class="text-2xl font-bold text-azul-950">{{ $resumen['registros'] }}</div></div>
            <div class="bg-white rounded-xl shadow p-5"><div class="text-xs uppercase text-gray-400 font-semibold">Lavadas</div><div class="text-2xl font-bold text-emerald-700">{{ $resumen['lavadas'] }}</div><div class="text-xs text-gray-500 mt-1">Movimientos de inventario</div></div>
            <div class="bg-white rounded-xl shadow p-5"><div class="text-xs uppercase text-gray-400 font-semibold">Salidas</div><div class="text-2xl font-bold text-amber-700">{{ $resumen['salidas'] }}</div><div class="text-xs text-gray-500 mt-1">Movimientos de inventario</div></div>
            <div class="bg-white rounded-xl shadow p-5"><div class="text-xs uppercase text-gray-400 font-semibold">Informativas</div><div class="text-2xl font-bold text-gray-700">{{ $resumen['informativas'] }}</div><div class="text-xs text-gray-500 mt-1">No afectan stock</div></div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
                <div><h3 class="text-sm font-bold uppercase text-azul-800">Detalle</h3><p class="text-xs text-gray-500 mt-1">{{ \Illuminate\Support\Carbon::parse($desde)->format('d/m/Y') }} al {{ \Illuminate\Support\Carbon::parse($hasta)->format('d/m/Y') }}</p></div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Fecha</th><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3 text-center">Cant.</th><th class="py-2 pr-3">Clase</th><th class="py-2 pr-3">Responsable</th><th class="py-2 pr-3">Nota</th><th class="py-2"></th></tr></thead>
                    <tbody>
                    @forelse($movimientos as $m)
                        <tr class="border-b last:border-0">
                            <td class="py-2.5 pr-3 text-gray-500">{{ optional($m->fecha)->format('d/m/Y') }}</td>
                            <td class="py-2.5 pr-3 font-medium">{{ $m->tipo }}</td>
                            <td class="py-2.5 pr-3 text-center font-semibold">{{ $m->cantidad }}</td>
                            <td class="py-2.5 pr-3">@if(!$m->cuenta)<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Informativo</span>@elseif($m->movimiento==='lavada')<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Lavado</span>@else<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Salida</span>@endif</td>
                            <td class="py-2.5 pr-3">{{ $m->responsable ?: '—' }}</td>
                            <td class="py-2.5 pr-3 text-gray-500">{{ $m->nota ?: '—' }}</td>
                            <td class="py-2.5 text-right">@if(auth()->user()->esAdmin())<form action="{{ route('pichingas.destroy',$m) }}" method="POST" data-confirm="¿Eliminar este registro?">@csrf @method('DELETE')<button class="text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-4"></i></button></form>@endif</td>
                        </tr>
                    @empty<tr><td colspan="7" class="py-10 text-center text-gray-400">No hay movimientos con esos filtros.</td></tr>@endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $movimientos->links() }}</div>
        </div>
    </div>
</x-app-layout>
