<x-app-layout title="Control de pichingas">
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-3">
                <div class="size-10 rounded-xl bg-azul-50 text-azul-800 flex items-center justify-center">
                    <i data-lucide="package-check" class="size-5"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-azul-950">Control de Pichingas</h2>
                    <p class="text-sm text-gray-500">Lavado, salidas, inventario y comunicación operativa en un solo flujo.</p>
                </div>
            </div>
            <a href="{{ route('pichingas.historial') }}" class="inline-flex items-center gap-2 border border-gray-300 bg-white hover:bg-gray-50 text-sm font-semibold px-4 py-2 rounded-lg">
                <i data-lucide="history" class="size-4"></i> Historial completo
            </a>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="max-w-7xl mx-auto mb-4 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
            <div class="font-semibold mb-1">Revise la información:</div>
            <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="max-w-7xl mx-auto space-y-5" x-data="{ tab: 'operaciones' }">
        <section class="bg-white rounded-2xl ring-1 ring-gray-200 p-4 md:p-5">
            <form method="GET" class="grid md:grid-cols-[220px_1fr_auto] gap-3 items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Fecha de trabajo</label>
                    <input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Responsable del SMS</label>
                    <select name="responsable" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
                        <option value="">Todos los responsables</option>
                        @foreach ($responsables as $r)
                            <option value="{{ $r }}" @selected(request('responsable')===$r)>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="inline-flex justify-center items-center gap-2 bg-azul-800 hover:bg-azul-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg">
                    <i data-lucide="refresh-cw" class="size-4"></i> Actualizar
                </button>
            </form>
        </section>

        <section class="grid sm:grid-cols-2 xl:grid-cols-4 gap-3">
            <div class="bg-white rounded-2xl ring-1 ring-gray-200 p-5">
                <div class="flex items-center justify-between"><span class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Entradas hoy</span><i data-lucide="arrow-down-to-line" class="size-4 text-emerald-600"></i></div>
                <div class="text-3xl font-bold text-emerald-700 mt-2">{{ $resumenDia['lavadas'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Pichingas lavadas incorporadas</div>
            </div>
            <div class="bg-white rounded-2xl ring-1 ring-gray-200 p-5">
                <div class="flex items-center justify-between"><span class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Salidas hoy</span><i data-lucide="arrow-up-from-line" class="size-4 text-amber-600"></i></div>
                <div class="text-3xl font-bold text-amber-700 mt-2">{{ $resumenDia['salidas'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Unidades descontadas del stock</div>
            </div>
            <div class="bg-white rounded-2xl ring-1 ring-gray-200 p-5">
                <div class="flex items-center justify-between"><span class="text-xs uppercase tracking-wide text-gray-500 font-semibold">Informativos</span><i data-lucide="clipboard-list" class="size-4 text-gray-500"></i></div>
                <div class="text-3xl font-bold text-gray-800 mt-2">{{ $resumenDia['informativas'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Registros sin efecto en inventario</div>
            </div>
            <div class="bg-azul-950 text-white rounded-2xl p-5">
                <div class="flex items-center justify-between"><span class="text-xs uppercase tracking-wide text-white/70 font-semibold">Stock disponible</span><i data-lucide="boxes" class="size-4 text-oro-400"></i></div>
                <div class="text-3xl font-bold mt-2">{{ $resumenDia['stock'] }}</div>
                <div class="text-xs text-white/65 mt-1">Existencia limpia total</div>
            </div>
        </section>

        <nav class="bg-white rounded-xl ring-1 ring-gray-200 p-1 flex gap-1 overflow-x-auto">
            @foreach([
                ['operaciones','circle-plus','Operaciones'],
                ['inventario','boxes','Inventario'],
                ['dia','list-checks','Movimientos'],
                ['tipos','tags','Catálogo'],
                ['mensaje','message-circle','SMS / WhatsApp'],
            ] as [$key,$icon,$label])
                <button type="button" @click="tab='{{ $key }}'" :class="tab==='{{ $key }}' ? 'bg-azul-800 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50'" class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold transition">
                    <i data-lucide="{{ $icon }}" class="size-4"></i> {{ $label }}
                </button>
            @endforeach
        </nav>

        <section x-show="tab==='operaciones'" x-cloak
                 x-data="{ operacion: @js(old('cuenta') === '0' ? 'informativo' : old('movimiento', 'lavada')) }"
                 class="grid xl:grid-cols-[minmax(0,1.6fr)_minmax(300px,.7fr)] gap-5">
            <div class="bg-white rounded-2xl ring-1 ring-gray-200 overflow-hidden">
                <div class="px-5 md:px-6 py-5 border-b border-gray-100">
                    <h3 class="font-bold text-azul-950">Registrar operación</h3>
                    <p class="text-sm text-gray-500 mt-1">Un único formulario para entradas, salidas y registros informativos.</p>
                </div>

                <form action="{{ route('pichingas.store') }}" method="POST" class="p-5 md:p-6 space-y-6">
                    @csrf
                    <input type="hidden" name="movimiento" :value="operacion === 'salida' ? 'salida' : 'lavada'">
                    <input type="hidden" name="cuenta" :value="operacion === 'informativo' ? '0' : '1'">

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-2">Tipo de operación</label>
                        <div class="grid sm:grid-cols-3 gap-2">
                            <button type="button" @click="operacion='lavada'" :class="operacion==='lavada' ? 'border-emerald-500 bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'" class="text-left rounded-xl border p-4 transition">
                                <div class="flex items-center gap-2 font-bold"><i data-lucide="arrow-down-to-line" class="size-4"></i> Entrada / Lavado</div>
                                <div class="text-xs opacity-70 mt-1">Suma al inventario limpio.</div>
                            </button>
                            <button type="button" @click="operacion='salida'" :class="operacion==='salida' ? 'border-amber-500 bg-amber-50 text-amber-800 ring-1 ring-amber-200' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'" class="text-left rounded-xl border p-4 transition">
                                <div class="flex items-center gap-2 font-bold"><i data-lucide="arrow-up-from-line" class="size-4"></i> Salida</div>
                                <div class="text-xs opacity-70 mt-1">Descuenta stock disponible.</div>
                            </button>
                            <button type="button" @click="operacion='informativo'" :class="operacion==='informativo' ? 'border-azul-500 bg-azul-50 text-azul-900 ring-1 ring-azul-200' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'" class="text-left rounded-xl border p-4 transition">
                                <div class="flex items-center gap-2 font-bold"><i data-lucide="clipboard-plus" class="size-4"></i> Informativo</div>
                                <div class="text-xs opacity-70 mt-1">No modifica inventario.</div>
                            </button>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Fecha</label>
                            <input type="date" name="fecha" value="{{ old('fecha', $fecha->format('Y-m-d')) }}" required class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Cantidad</label>
                            <input type="number" name="cantidad" value="{{ old('cantidad') }}" min="1" step="1" required placeholder="0" class="w-full rounded-lg border-gray-300 text-sm">
                        </div>

                        <template x-if="operacion !== 'informativo'">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tipo de pichinga</label>
                                <select name="tipo" required class="w-full rounded-lg border-gray-300 text-sm">
                                    <option value="">Seleccione un tipo</option>
                                    @foreach($tipos as $t)
                                        <option value="{{ $t->nombre }}" @selected(old('tipo')===$t->nombre)>{{ $t->nombre }} · disponible {{ (int)($disponiblePorTipo[$t->nombre] ?? 0) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </template>

                        <template x-if="operacion === 'informativo'">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Descripción</label>
                                <input type="text" name="tipo" value="{{ old('tipo') }}" required maxlength="255" placeholder="Ej. Pedido especial de pichingas" class="w-full rounded-lg border-gray-300 text-sm">
                            </div>
                        </template>

                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Responsable</label>
                            <select name="responsable" :required="operacion !== 'informativo'" class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="">Seleccione personal</option>
                                @foreach($personal as $per)
                                    <option value="{{ $per->nombre }}" @selected(old('responsable')===$per->nombre)>{{ $per->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nota</label>
                            <input type="text" name="nota" value="{{ old('nota') }}" maxlength="255" placeholder="Opcional" class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 flex-wrap pt-1">
                        <p class="text-xs text-gray-500" x-show="operacion==='salida'">El sistema valida el stock y no permite inventario negativo.</p>
                        <p class="text-xs text-gray-500" x-show="operacion==='lavada'">La cantidad se incorpora inmediatamente al inventario limpio.</p>
                        <p class="text-xs text-gray-500" x-show="operacion==='informativo'">Este registro aparecerá en la actividad, pero no altera existencias.</p>
                        <button class="inline-flex items-center gap-2 bg-azul-800 hover:bg-azul-700 text-white font-semibold text-sm px-5 py-2.5 rounded-lg ml-auto">
                            <i data-lucide="save" class="size-4"></i>
                            <span x-text="operacion==='lavada' ? 'Guardar entrada' : (operacion==='salida' ? 'Guardar salida' : 'Guardar informativo')"></span>
                        </button>
                    </div>
                </form>
            </div>

            <aside class="space-y-4">
                <div class="bg-white rounded-2xl ring-1 ring-gray-200 p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div><h3 class="font-bold text-azul-950">Existencias rápidas</h3><p class="text-xs text-gray-500 mt-1">Stock disponible por tipo.</p></div>
                        <i data-lucide="warehouse" class="size-5 text-azul-700"></i>
                    </div>
                    <div class="space-y-2.5 max-h-[390px] overflow-y-auto pr-1">
                        @forelse($inventario as $inv)
                            @if($inv->activo || $inv->disponible > 0)
                                <div class="flex items-center justify-between gap-3 border-b border-gray-100 pb-2.5 last:border-0">
                                    <div class="min-w-0"><div class="text-sm font-medium text-gray-800 truncate">{{ $inv->tipo }}</div><div class="text-xs text-gray-400">{{ $inv->activo ? 'Activo' : 'Fuera de catálogo' }}</div></div>
                                    <div class="text-lg font-bold {{ $inv->disponible > 0 ? 'text-azul-950' : 'text-gray-400' }}">{{ $inv->disponible }}</div>
                                </div>
                            @endif
                        @empty
                            <div class="text-sm text-gray-400 text-center py-6">Sin tipos registrados.</div>
                        @endforelse
                    </div>
                </div>
            </aside>
        </section>

        <section x-show="tab==='inventario'" x-cloak class="bg-white rounded-2xl ring-1 ring-gray-200 overflow-hidden">
            <div class="px-5 md:px-6 py-5 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
                <div><h3 class="font-bold text-azul-950">Inventario actual</h3><p class="text-sm text-gray-500 mt-1">Entradas acumuladas menos salidas acumuladas.</p></div>
                <div class="text-right"><div class="text-xs uppercase text-gray-400 font-semibold">Disponible total</div><div class="text-2xl font-bold text-azul-950">{{ $resumenDia['stock'] }}</div></div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500"><tr><th class="px-6 py-3 text-left">Tipo</th><th class="px-4 py-3 text-center">Entradas</th><th class="px-4 py-3 text-center">Salidas</th><th class="px-4 py-3 text-center">Disponible</th><th class="px-6 py-3 text-center">Estado</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                    @forelse($inventario as $inv)
                        <tr class="hover:bg-gray-50/60"><td class="px-6 py-3.5 font-medium text-gray-900">{{ $inv->tipo }}</td><td class="px-4 py-3.5 text-center text-emerald-700 font-semibold">{{ $inv->lavadas }}</td><td class="px-4 py-3.5 text-center text-amber-700 font-semibold">{{ $inv->salidas }}</td><td class="px-4 py-3.5 text-center text-lg font-bold text-azul-950">{{ $inv->disponible }}</td><td class="px-6 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $inv->activo ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">{{ $inv->activo ? 'Activo' : 'Fuera de catálogo' }}</span></td></tr>
                    @empty<tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">Todavía no hay inventario registrado.</td></tr>@endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section x-show="tab==='dia'" x-cloak class="bg-white rounded-2xl ring-1 ring-gray-200 overflow-hidden">
            <div class="px-5 md:px-6 py-5 border-b border-gray-100 flex items-center justify-between gap-3 flex-wrap">
                <div><h3 class="font-bold text-azul-950">Movimientos del {{ $fecha->format('d/m/Y') }}</h3><p class="text-sm text-gray-500 mt-1">Trazabilidad operativa de la fecha seleccionada.</p></div>
                <a href="{{ route('pichingas.historial', ['desde'=>$fecha->format('Y-m-d'),'hasta'=>$fecha->format('Y-m-d')]) }}" class="text-sm font-semibold text-azul-800 hover:text-oro-700">Abrir historial →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500"><tr><th class="px-6 py-3 text-left">Tipo / descripción</th><th class="px-4 py-3 text-center">Cantidad</th><th class="px-4 py-3 text-left">Operación</th><th class="px-4 py-3 text-left">Responsable</th><th class="px-4 py-3 text-left">Nota</th><th class="px-6 py-3"></th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                    @forelse($movs as $m)
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-6 py-3.5 font-medium text-gray-900">{{ $m->tipo }}</td>
                            <td class="px-4 py-3.5 text-center font-bold">{{ $m->cantidad }}</td>
                            <td class="px-4 py-3.5">@if(!$m->cuenta)<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-azul-50 text-azul-800">Informativo</span>@elseif($m->movimiento==='lavada')<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Entrada</span>@else<span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Salida</span>@endif</td>
                            <td class="px-4 py-3.5">{{ $m->responsable ?: '—' }}</td>
                            <td class="px-4 py-3.5 text-gray-500">{{ $m->nota ?: '—' }}</td>
                            <td class="px-6 py-3.5 text-right">@if(auth()->user()->esAdmin())<form action="{{ route('pichingas.destroy',$m) }}" method="POST" data-confirm="¿Eliminar este movimiento? Esta acción recalcula el inventario.">@csrf @method('DELETE')<button title="Eliminar movimiento" class="text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-4"></i></button></form>@endif</td>
                        </tr>
                    @empty<tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">No hay movimientos en esta fecha.</td></tr>@endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section x-show="tab==='tipos'" x-cloak class="space-y-4">
            <div class="bg-white rounded-2xl ring-1 ring-gray-200 p-5 md:p-6">
                <div class="flex items-center justify-between gap-4 flex-wrap mb-5">
                    <div><h3 class="font-bold text-azul-950">Catálogo de tipos</h3><p class="text-sm text-gray-500 mt-1">Edite, active, desactive o elimine tipos. Al renombrar se actualiza también su historial.</p></div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500"><tr><th class="px-4 py-3 text-left">Tipo</th><th class="px-4 py-3 text-center">Disponible</th><th class="px-4 py-3 text-center">Estado</th><th class="px-4 py-3 text-right">Administración</th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                        @forelse($tiposCatalogo as $t)
                            @php $stockTipo = (int)($disponiblePorTipo[$t->nombre] ?? 0); @endphp
                            <tr x-data="{ editar:false }" class="align-middle">
                                <td class="px-4 py-3.5 min-w-[300px]">
                                    <div x-show="!editar" class="font-medium text-gray-900">{{ $t->nombre }}</div>
                                    @if(auth()->user()->esAdmin())
                                        <form x-show="editar" x-cloak action="{{ route('pichingas.tipo.actualizar',$t) }}" method="POST" class="flex items-center gap-2">
                                            @csrf @method('PUT')
                                            <input type="text" name="nombre" value="{{ $t->nombre }}" maxlength="255" required class="w-full rounded-lg border-gray-300 text-sm">
                                            <button class="inline-flex items-center gap-1.5 bg-azul-800 text-white px-3 py-2 rounded-lg text-xs font-semibold"><i data-lucide="check" class="size-3.5"></i> Guardar</button>
                                            <button type="button" @click="editar=false" class="px-2 py-2 text-xs font-semibold text-gray-500">Cancelar</button>
                                        </form>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center font-bold text-azul-950">{{ $stockTipo }}</td>
                                <td class="px-4 py-3.5 text-center"><span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $t->activo ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">{{ $t->activo ? 'Activo' : 'Inactivo' }}</span></td>
                                <td class="px-4 py-3.5 text-right">
                                    @if(auth()->user()->esAdmin())
                                        <div x-show="!editar" class="inline-flex items-center justify-end gap-2 flex-wrap">
                                            <button type="button" @click="editar=true" class="inline-flex items-center gap-1 text-xs font-semibold text-azul-800 hover:text-azul-600"><i data-lucide="pencil" class="size-3.5"></i> Editar</button>
                                            <form action="{{ route('pichingas.tipo.estado',$t) }}" method="POST" class="inline">@csrf @method('PATCH')<button class="inline-flex items-center gap-1 text-xs font-semibold {{ $t->activo ? 'text-amber-700' : 'text-emerald-700' }}"><i data-lucide="power" class="size-3.5"></i> {{ $t->activo ? 'Desactivar' : 'Reactivar' }}</button></form>
                                            <form action="{{ route('pichingas.tipo.borrar',$t) }}" method="POST" class="inline" data-confirm="¿Eliminar este tipo del catálogo? El historial de movimientos se conservará.">@csrf @method('DELETE')<button @disabled($stockTipo !== 0) title="{{ $stockTipo !== 0 ? 'Debe dejar el stock en 0 antes de eliminar' : 'Eliminar tipo' }}" class="inline-flex items-center gap-1 text-xs font-semibold {{ $stockTipo !== 0 ? 'text-gray-300 cursor-not-allowed' : 'text-red-600 hover:text-red-700' }}"><i data-lucide="trash-2" class="size-3.5"></i> Eliminar</button></form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty<tr><td colspan="4" class="px-4 py-10 text-center text-gray-400">No hay tipos registrados.</td></tr>@endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-2xl ring-1 ring-gray-200 p-5 md:p-6">
                <form action="{{ route('pichingas.tipo') }}" method="POST" class="grid md:grid-cols-[1fr_auto] gap-3 items-end">
                    @csrf
                    <div><label class="block text-xs font-semibold text-gray-600 mb-1.5">Agregar nuevo tipo</label><input type="text" name="nombre" required maxlength="255" placeholder="Ej. Pichinga 20 L azul" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <button class="inline-flex justify-center items-center gap-2 bg-azul-800 hover:bg-azul-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg"><i data-lucide="plus" class="size-4"></i> Agregar tipo</button>
                </form>
            </div>
        </section>

        <section x-show="tab==='mensaje'" x-cloak class="bg-white rounded-2xl ring-1 ring-gray-200 overflow-hidden">
            <div class="px-5 md:px-6 py-5 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <h3 class="font-bold text-azul-950">SMS operativo de pichingas</h3>
                    <p class="text-sm text-gray-500 mt-1">Sin total general, con cada producto separado y sin mostrar tipos cuyo disponible sea 0.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="reiCopiar()" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3.5 py-2 rounded-lg"><i data-lucide="copy" class="size-4"></i> Copiar</button>
                    <a id="reiWa" href="#" target="_blank" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-3.5 py-2 rounded-lg"><i data-lucide="send" class="size-4"></i> WhatsApp</a>
                </div>
            </div>
            <div class="p-5 md:p-6 bg-gray-50/60">
                <textarea id="reiSms" oninput="reiAct()" class="w-full min-h-[380px] font-mono text-sm leading-6 text-gray-900 bg-white border border-gray-200 rounded-xl p-4 focus:border-azul-600 focus:ring-azul-600">{{ $sms }}</textarea>
            </div>
        </section>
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
                Swal.fire({icon:'success', title:'Mensaje copiado', text:'Listo para compartir.', timer:1200, showConfirmButton:false});
            });
        }
        document.addEventListener('DOMContentLoaded', reiAct);
    </script>
</x-app-layout>
