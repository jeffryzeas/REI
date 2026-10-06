<x-app-layout title="Pichingas">
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <div class="flex items-center gap-2">
                <i data-lucide="package-check" class="size-5 text-azul-800"></i>
                <h2 class="text-xl font-bold text-azul-950">Inventario de Pichingas</h2>
            </div>
            <a href="{{ route('pichingas.historial') }}" class="inline-flex items-center gap-2 border border-gray-300 bg-white hover:bg-gray-50 text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="history" class="size-4"></i> Historial general</a>
        </div>
    </x-slot>

    @php $tabInicial = in_array(request('tab'), ['inventario', 'informativos', 'mensaje'], true) ? request('tab') : 'inventario'; @endphp

    <div class="max-w-6xl mx-auto" x-data="{ tab: '{{ $tabInicial }}', nuevoTipo: false }">

        {{-- Tarjetas de resumen (igual que solvente / pintura) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3"><div class="size-11 rounded-xl bg-emerald-500/15 flex items-center justify-center shrink-0"><i data-lucide="arrow-down-to-line" class="size-5 text-emerald-600"></i></div><div><div class="text-xs text-gray-500">Entradas hoy</div><div class="text-xl font-bold text-emerald-700">{{ $resumenDia['lavadas'] }}</div></div></div>
            <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3"><div class="size-11 rounded-xl bg-amber-500/15 flex items-center justify-center shrink-0"><i data-lucide="arrow-up-from-line" class="size-5 text-amber-600"></i></div><div><div class="text-xs text-gray-500">Salidas hoy</div><div class="text-xl font-bold text-amber-600">{{ $resumenDia['salidas'] }}</div></div></div>
            <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3"><div class="size-11 rounded-xl bg-azul-800/10 flex items-center justify-center shrink-0"><i data-lucide="boxes" class="size-5 text-azul-800"></i></div><div><div class="text-xs text-gray-500">Stock disponible</div><div class="text-xl font-bold text-azul-950">{{ $resumenDia['stock'] }}</div></div></div>
            <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3"><div class="size-11 rounded-xl bg-gray-500/10 flex items-center justify-center shrink-0"><i data-lucide="tags" class="size-5 text-gray-600"></i></div><div><div class="text-xs text-gray-500">Tipos activos</div><div class="text-xl font-bold text-gray-800">{{ $tiposCatalogo->where('activo', true)->count() }}</div></div></div>
        </div>

        {{-- Pestañas --}}
        <div class="flex flex-wrap gap-1 bg-white rounded-xl shadow p-1 mb-6">
            <button type="button" @click="tab='inventario'" :class="tab==='inventario' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="boxes" class="size-4"></i> Tipos e inventario</button>
            <button type="button" @click="tab='informativos'" :class="tab==='informativos' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="clipboard-list" class="size-4"></i> Informativos</button>
            <button type="button" @click="tab='mensaje'" :class="tab==='mensaje' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="message-circle" class="size-4"></i> Mensaje</button>
        </div>

        {{-- ============ TIPOS E INVENTARIO ============ --}}
        <div x-show="tab==='inventario'" x-cloak class="space-y-4">
            <div class="bg-azul-50 border border-azul-100 rounded-xl px-4 py-3 text-sm text-gray-600 flex gap-3"><i data-lucide="info" class="size-4 text-azul-800 mt-0.5 shrink-0"></i><div>Entre a un tipo con <strong>Abrir</strong> para registrar <strong>entradas (lavado)</strong>, <strong>salidas</strong> y ver/corregir su <strong>historial</strong>.</div></div>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between gap-3 flex-wrap mb-4">
                    <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="boxes" class="size-4"></i> Tipos de pichinga</h3>
                    <button type="button" @click="nuevoTipo = !nuevoTipo" class="inline-flex items-center gap-2 bg-oro-500 hover:bg-oro-700 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Nuevo tipo</button>
                </div>

                <form x-show="nuevoTipo" x-cloak action="{{ route('pichingas.tipo') }}" method="POST" class="grid md:grid-cols-[1fr_auto] gap-3 items-end mb-5 bg-gray-50 rounded-lg p-3">
                    @csrf
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Nombre del nuevo tipo</label><input type="text" name="nombre" required maxlength="255" placeholder="Ej. Pichinga 20 L azul" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                    <button class="inline-flex justify-center items-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="save" class="size-4"></i> Guardar tipo</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3 text-center">Entradas</th><th class="py-2 pr-3 text-center">Salidas</th><th class="py-2 pr-3 text-center">Disponible</th><th class="py-2 pr-3 text-center">Estado</th><th class="py-2">Acciones</th></tr></thead>
                        @forelse($tiposCatalogo as $t)
                            @php
                                $inv = $inventario->firstWhere('tipo', $t->nombre);
                                $stockTipo = (int) ($inv->disponible ?? 0);
                            @endphp
                            <tbody x-data="{ editar: false }" class="border-b last:border-0">
                                <tr x-show="!editar">
                                    <td class="py-2.5 pr-3 font-medium"><a href="{{ route('pichingas.tipo.show', $t) }}" class="hover:text-oro-700">{{ $t->nombre }}</a></td>
                                    <td class="py-2.5 pr-3 text-center text-emerald-700 font-semibold">{{ (int) ($inv->lavadas ?? 0) }}</td>
                                    <td class="py-2.5 pr-3 text-center text-amber-700 font-semibold">{{ (int) ($inv->salidas ?? 0) }}</td>
                                    <td class="py-2.5 pr-3 text-center font-bold {{ $stockTipo > 0 ? 'text-azul-950' : 'text-gray-400' }}">{{ $stockTipo }}</td>
                                    <td class="py-2.5 pr-3 text-center"><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $t->activo ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">{{ $t->activo ? 'Activo' : 'Inactivo' }}</span></td>
                                    <td class="py-2.5">
                                        <div class="flex items-center gap-3 flex-wrap">
                                            <a href="{{ route('pichingas.tipo.show', $t) }}" class="inline-flex items-center gap-1 bg-azul-800 hover:bg-oro-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg"><i data-lucide="folder-open" class="size-3.5"></i> Abrir</a>
                                            @if(auth()->user()->esAdmin())
                                                <button type="button" @click="editar=true" class="inline-flex items-center gap-1 text-xs font-semibold text-azul-800 hover:text-oro-700"><i data-lucide="pencil" class="size-3.5"></i> Renombrar</button>
                                                <form action="{{ route('pichingas.tipo.estado', $t) }}" method="POST" class="inline">@csrf @method('PATCH')<button class="inline-flex items-center gap-1 text-xs font-semibold {{ $t->activo ? 'text-amber-700' : 'text-emerald-700' }}"><i data-lucide="power" class="size-3.5"></i> {{ $t->activo ? 'Desactivar' : 'Reactivar' }}</button></form>
                                                <form action="{{ route('pichingas.tipo.borrar', $t) }}" method="POST" class="inline" data-confirm="¿Eliminar este tipo del catálogo? El historial se conserva.">@csrf @method('DELETE')<button @disabled($stockTipo !== 0) title="{{ $stockTipo !== 0 ? 'Debe dejar el stock en 0 antes de eliminar' : 'Eliminar tipo' }}" class="inline-flex items-center gap-1 text-xs font-semibold {{ $stockTipo !== 0 ? 'text-gray-300 cursor-not-allowed' : 'text-red-500 hover:text-red-700' }}"><i data-lucide="trash-2" class="size-3.5"></i></button></form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @if(auth()->user()->esAdmin())
                                <tr x-show="editar" x-cloak class="bg-azul-50/60">
                                    <td colspan="6" class="p-3">
                                        <form action="{{ route('pichingas.tipo.actualizar', $t) }}" method="POST" class="flex items-center gap-2 flex-wrap">
                                            @csrf @method('PUT')
                                            <input type="text" name="nombre" value="{{ $t->nombre }}" maxlength="255" required class="flex-1 min-w-[220px] rounded-lg border-gray-300 text-sm">
                                            <button type="button" @click="editar=false" class="px-2 py-2 text-xs font-semibold text-gray-500">Cancelar</button>
                                            <button class="inline-flex items-center gap-1.5 bg-azul-800 hover:bg-oro-500 text-white text-xs font-semibold px-3 py-2 rounded-lg"><i data-lucide="check" class="size-3.5"></i> Guardar</button>
                                        </form>
                                        <p class="text-[11px] text-gray-400 mt-2">Al renombrar, su historial también se renombra para no perder el inventario.</p>
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        @empty
                            <tbody><tr><td colspan="6" class="py-8 text-center text-gray-400">No hay tipos registrados. Use <strong>Nuevo tipo</strong> para empezar.</td></tr></tbody>
                        @endforelse
                    </table>
                </div>

                @php $fueraCatalogo = $inventario->filter(fn ($i) => ! $tiposCatalogo->contains('nombre', $i->tipo) && $i->disponible > 0); @endphp
                @if($fueraCatalogo->isNotEmpty())
                    <div class="mt-4 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 text-xs text-amber-800">
                        <strong>Con stock pero fuera del catálogo:</strong>
                        @foreach($fueraCatalogo as $fc) {{ $fc->tipo }} ({{ $fc->disponible }})@if(! $loop->last), @endif @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- ============ INFORMATIVOS ============ --}}
        <div x-show="tab==='informativos'" x-cloak class="space-y-4">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between gap-3 mb-4 flex-wrap"><h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="clipboard-plus" class="size-4"></i> Registro informativo</h3><span class="text-xs text-gray-500">No suma ni resta inventario.</span></div>
                <form action="{{ route('pichingas.store') }}" method="POST" class="grid md:grid-cols-6 gap-3 items-end">
                    @csrf
                    <input type="hidden" name="movimiento" value="lavada">
                    <input type="hidden" name="cuenta" value="0">
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ old('fecha', $fecha->format('Y-m-d')) }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Cantidad</label><input type="number" name="cantidad" min="1" step="1" value="{{ old('cantidad') }}" required placeholder="0" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div class="md:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Descripción</label><input type="text" name="tipo" value="{{ old('tipo') }}" required maxlength="255" placeholder="Ej. Pedido especial de pichingas" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label><select name="responsable" class="w-full rounded-lg border-gray-300 text-sm"><option value="">—</option>@foreach($personal as $per)<option value="{{ $per->nombre }}" @selected(old('responsable')===$per->nombre)>{{ $per->nombre }}</option>@endforeach</select></div>
                    <button class="inline-flex items-center justify-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Guardar</button>
                    <div class="md:col-span-6"><label class="block text-xs font-medium text-gray-500 mb-1">Nota</label><input type="text" name="nota" value="{{ old('nota') }}" maxlength="255" placeholder="Opcional" class="w-full rounded-lg border-gray-300 text-sm"></div>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center justify-between gap-3 flex-wrap mb-4">
                    <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="list-checks" class="size-4"></i> Informativos del {{ $fecha->format('d/m/Y') }}</h3>
                    <form method="GET" class="flex items-center gap-2"><input type="hidden" name="tab" value="informativos"><input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" class="rounded-lg border-gray-300 text-sm"><button class="inline-flex items-center gap-1 bg-azul-800 hover:bg-oro-500 text-white text-xs font-semibold px-3 py-2 rounded-lg"><i data-lucide="filter" class="size-3.5"></i> Ver</button></form>
                </div>
                @php $volverInfo = request()->fullUrlWithQuery(['tab' => 'informativos']); @endphp
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Descripción</th><th class="py-2 pr-3 text-center">Cantidad</th><th class="py-2 pr-3">Responsable</th><th class="py-2 pr-3">Nota</th><th class="py-2 text-right">Acciones</th></tr></thead>
                        @forelse($informativos as $m)
                            @include('pichingas._fila_movimiento', ['m' => $m, 'volver' => $volverInfo, 'mostrarFecha' => false, 'mostrarTipo' => true, 'columnas' => 5])
                        @empty
                            <tbody><tr><td colspan="5" class="py-6 text-center text-gray-400">No hay registros informativos en esta fecha.</td></tr></tbody>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>

        {{-- ============ MENSAJE ============ --}}
        <div x-show="tab==='mensaje'" x-cloak class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between gap-3 flex-wrap mb-4">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="message-circle" class="size-4"></i> Mensaje para WhatsApp</h3>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="reiCopiar()" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="copy" class="size-4"></i> Copiar</button>
                    <a id="reiWa" href="#" target="_blank" class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="send" class="size-4"></i> Enviar por WhatsApp</a>
                </div>
            </div>
            <form method="GET" class="grid sm:grid-cols-[200px_1fr_auto] gap-2 items-end mb-4 bg-gray-50 rounded-lg p-3">
                <input type="hidden" name="tab" value="mensaje">
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" class="w-full rounded-lg border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label><select name="responsable" class="w-full rounded-lg border-gray-300 text-sm"><option value="">Todos</option>@foreach ($responsables as $r)<option value="{{ $r }}" @selected(request('responsable')===$r)>{{ $r }}</option>@endforeach</select></div>
                <button class="inline-flex items-center justify-center gap-1 bg-azul-800 hover:bg-oro-500 text-white text-xs font-semibold px-3 py-2 rounded-lg"><i data-lucide="refresh-cw" class="size-3.5"></i> Actualizar</button>
            </form>
            <textarea id="reiSms" oninput="reiAct()" class="w-full min-h-[340px] font-mono text-sm leading-6 text-gray-800 bg-gray-50 border border-gray-200 rounded-lg p-4 focus:border-azul-600 focus:ring-azul-600">{{ $sms }}</textarea>
        </div>
    </div>

    <script>
        function reiAct(){
            const t = document.getElementById('reiSms');
            const wa = document.getElementById('reiWa');
            if (t && wa) wa.href = 'https://wa.me/?text=' + encodeURIComponent(t.value);
        }
        function reiCopiar(){
            const t = document.getElementById('reiSms');
            if (!t) return;
            navigator.clipboard.writeText(t.value).then(function(){
                Swal.fire({icon:'success', title:'Copiado', timer:1000, showConfirmButton:false});
            });
        }
        document.addEventListener('DOMContentLoaded', reiAct);
    </script>
</x-app-layout>
