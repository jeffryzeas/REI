<x-app-layout title="Lavado de pichingas">
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-2">
                <i data-lucide="washing-machine" class="size-5 text-azul-800"></i>
                <h2 class="text-xl font-bold text-azul-950">Lavado de pichingas</h2>
            </div>
            <a href="{{ route('pichingas.historial') }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-4 py-2 rounded-lg">
                <i data-lucide="history" class="size-4"></i> Historial
            </a>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="max-w-6xl mx-auto mb-4 bg-red-50 border border-red-200 text-red-700 rounded-xl px-4 py-3 text-sm">
            <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="max-w-6xl mx-auto space-y-6" x-data="{ tab: 'registrar' }">
        <div class="bg-white rounded-xl shadow p-4">
            <form method="GET" class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Fecha de trabajo</label>
                    <input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Responsable para mensaje</label>
                    <select name="responsable" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
                        <option value="">Todos</option>
                        @foreach ($responsables as $r)<option value="{{ $r }}" @selected(request('responsable')===$r)>{{ $r }}</option>@endforeach
                    </select>
                </div>
                <button class="inline-flex items-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    <i data-lucide="refresh-cw" class="size-4"></i> Ver fecha
                </button>
            </form>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl shadow p-5">
                <div class="text-xs uppercase text-gray-400 font-semibold">Lavadas hoy</div>
                <div class="text-2xl font-bold text-emerald-700">{{ $resumenDia['lavadas'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Entradas a stock limpio</div>
            </div>
            <div class="bg-white rounded-xl shadow p-5">
                <div class="text-xs uppercase text-gray-400 font-semibold">Salidas hoy</div>
                <div class="text-2xl font-bold text-amber-700">{{ $resumenDia['salidas'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Descontadas del inventario</div>
            </div>
            <div class="bg-white rounded-xl shadow p-5">
                <div class="text-xs uppercase text-gray-400 font-semibold">Informativas hoy</div>
                <div class="text-2xl font-bold text-gray-700">{{ $resumenDia['informativas'] }}</div>
                <div class="text-xs text-gray-500 mt-1">No modifican stock</div>
            </div>
            <div class="bg-white rounded-xl shadow p-5">
                <div class="text-xs uppercase text-gray-400 font-semibold">Stock limpio actual</div>
                <div class="text-2xl font-bold text-azul-950">{{ $resumenDia['stock'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Todos los tipos</div>
            </div>
        </div>

        <div class="flex flex-wrap gap-1 bg-white rounded-xl shadow p-1">
            <button @click="tab='registrar'" :class="tab==='registrar' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="plus-circle" class="size-4"></i> Registrar</button>
            <button @click="tab='inventario'" :class="tab==='inventario' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="boxes" class="size-4"></i> Inventario</button>
            <button @click="tab='dia'" :class="tab==='dia' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="calendar-days" class="size-4"></i> Movimientos del día</button>
            <button @click="tab='tipos'" :class="tab==='tipos' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="tags" class="size-4"></i> Tipos</button>
            <button @click="tab='mensaje'" :class="tab==='mensaje' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="message-circle" class="size-4"></i> Mensaje</button>
        </div>

        <div x-show="tab==='registrar'" x-cloak class="space-y-5">
            <div class="grid lg:grid-cols-2 gap-5">
                <div class="bg-white rounded-xl shadow p-6 border-t-4 border-emerald-500">
                    <div class="flex items-start gap-3 mb-4">
                        <div class="size-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center"><i data-lucide="sparkles" class="size-4"></i></div>
                        <div><h3 class="font-bold text-azul-950">Registrar lavado</h3><p class="text-xs text-gray-500">Una pichinga lavada entra al inventario limpio.</p></div>
                    </div>
                    <form action="{{ route('pichingas.store') }}" method="POST" class="grid sm:grid-cols-2 gap-3">
                        @csrf
                        <input type="hidden" name="cuenta" value="1"><input type="hidden" name="movimiento" value="lavada">
                        <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                        <div><label class="block text-xs font-medium text-gray-500 mb-1">Cantidad</label><input type="number" name="cantidad" min="1" step="1" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Tipo de pichinga</label><select name="tipo" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Seleccione tipo</option>@foreach($tipos as $t)<option value="{{ $t->nombre }}">{{ $t->nombre }}</option>@endforeach</select></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label><select name="responsable" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Seleccione personal</option>@foreach($personal as $per)<option value="{{ $per->nombre }}">{{ $per->nombre }}</option>@endforeach</select></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Nota</label><input type="text" name="nota" maxlength="255" placeholder="Opcional" class="w-full rounded-lg border-gray-300 text-sm"></div>
                        <div class="sm:col-span-2"><button class="w-full inline-flex justify-center items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg"><i data-lucide="plus" class="size-4"></i> Registrar lavado</button></div>
                    </form>
                </div>

                <div class="bg-white rounded-xl shadow p-6 border-t-4 border-amber-500">
                    <div class="flex items-start gap-3 mb-4">
                        <div class="size-9 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center"><i data-lucide="package-minus" class="size-4"></i></div>
                        <div><h3 class="font-bold text-azul-950">Registrar salida</h3><p class="text-xs text-gray-500">Descuenta inventario. Nunca permitirá saldo negativo.</p></div>
                    </div>
                    <form action="{{ route('pichingas.store') }}" method="POST" class="grid sm:grid-cols-2 gap-3">
                        @csrf
                        <input type="hidden" name="cuenta" value="1"><input type="hidden" name="movimiento" value="salida">
                        <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                        <div><label class="block text-xs font-medium text-gray-500 mb-1">Cantidad</label><input type="number" name="cantidad" min="1" step="1" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Tipo de pichinga</label><select name="tipo" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Seleccione tipo</option>@foreach($tipos as $t)<option value="{{ $t->nombre }}">{{ $t->nombre }} · disponible {{ (int)($disponiblePorTipo[$t->nombre] ?? 0) }}</option>@endforeach</select></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label><select name="responsable" required class="w-full rounded-lg border-gray-300 text-sm"><option value="">Seleccione personal</option>@foreach($personal as $per)<option value="{{ $per->nombre }}">{{ $per->nombre }}</option>@endforeach</select></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Nota</label><input type="text" name="nota" maxlength="255" placeholder="Ej. Entrega a cliente" class="w-full rounded-lg border-gray-300 text-sm"></div>
                        <div class="sm:col-span-2"><button class="w-full inline-flex justify-center items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg"><i data-lucide="minus" class="size-4"></i> Registrar salida</button></div>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border-l-4 border-gray-300">
                <div class="flex items-start gap-3 mb-4"><i data-lucide="clipboard-plus" class="size-5 text-gray-500 mt-0.5"></i><div><h3 class="font-bold text-azul-950">Registro informativo</h3><p class="text-xs text-gray-500">Para pedidos o trabajos que quieras incluir en el mensaje del día, pero que <strong>no afectan el inventario</strong>.</p></div></div>
                <form action="{{ route('pichingas.store') }}" method="POST" class="grid md:grid-cols-6 gap-3 items-end">
                    @csrf
                    <input type="hidden" name="cuenta" value="0"><input type="hidden" name="movimiento" value="lavada">
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div class="md:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Descripción</label><input type="text" name="tipo" required maxlength="255" placeholder="Ej. Pedido especial de pichingas" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Cantidad</label><input type="number" name="cantidad" min="1" step="1" required class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label><select name="responsable" class="w-full rounded-lg border-gray-300 text-sm"><option value="">—</option>@foreach($personal as $per)<option value="{{ $per->nombre }}">{{ $per->nombre }}</option>@endforeach</select></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Nota</label><input type="text" name="nota" maxlength="255" class="w-full rounded-lg border-gray-300 text-sm"></div>
                    <div class="md:col-span-6"><button class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Guardar informativo</button></div>
                </form>
            </div>
        </div>

        <div x-show="tab==='inventario'" x-cloak class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between gap-3 mb-4"><div><h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="boxes" class="size-4"></i> Inventario actual</h3><p class="text-xs text-gray-500 mt-1">Existencia = lavadas acumuladas − salidas acumuladas.</p></div><div class="text-right"><div class="text-xs text-gray-400 uppercase">Total disponible</div><div class="text-2xl font-bold text-azul-950">{{ $resumenDia['stock'] }}</div></div></div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3 text-center">Lavadas</th><th class="py-2 pr-3 text-center">Salidas</th><th class="py-2 pr-3 text-center">Disponible</th><th class="py-2 text-center">Estado</th></tr></thead>
                    <tbody>
                    @forelse($inventario as $inv)
                        <tr class="border-b last:border-0"><td class="py-2.5 pr-3 font-medium">{{ $inv->tipo }}</td><td class="py-2.5 pr-3 text-center text-emerald-700">{{ $inv->lavadas }}</td><td class="py-2.5 pr-3 text-center text-amber-700">{{ $inv->salidas }}</td><td class="py-2.5 pr-3 text-center font-bold text-azul-950">{{ $inv->disponible }}</td><td class="py-2.5 text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $inv->activo ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">{{ $inv->activo ? 'Activo' : 'Inactivo' }}</span></td></tr>
                    @empty<tr><td colspan="5" class="py-8 text-center text-gray-400">Todavía no hay tipos ni movimientos.</td></tr>@endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="tab==='dia'" x-cloak class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between mb-4"><div><h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="calendar-days" class="size-4"></i> Movimientos del {{ $fecha->format('d/m/Y') }}</h3><p class="text-xs text-gray-500 mt-1">Todos los registros de la fecha seleccionada.</p></div><a href="{{ route('pichingas.historial', ['desde'=>$fecha->format('Y-m-d'),'hasta'=>$fecha->format('Y-m-d')]) }}" class="text-xs font-semibold text-azul-800 hover:text-oro-700">Ver en historial</a></div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Tipo / descripción</th><th class="py-2 pr-3 text-center">Cant.</th><th class="py-2 pr-3">Clase</th><th class="py-2 pr-3">Responsable</th><th class="py-2 pr-3">Nota</th><th class="py-2"></th></tr></thead>
                    <tbody>
                    @forelse($movs as $m)
                        <tr class="border-b last:border-0">
                            <td class="py-2.5 pr-3 font-medium">{{ $m->tipo }}</td>
                            <td class="py-2.5 pr-3 text-center font-semibold">{{ $m->cantidad }}</td>
                            <td class="py-2.5 pr-3">@if(!$m->cuenta)<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Informativo</span>@elseif($m->movimiento==='lavada')<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Lavado</span>@else<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Salida</span>@endif</td>
                            <td class="py-2.5 pr-3">{{ $m->responsable ?: '—' }}</td>
                            <td class="py-2.5 pr-3 text-gray-500">{{ $m->nota ?: '—' }}</td>
                            <td class="py-2.5 text-right">@if(auth()->user()->esAdmin())<form action="{{ route('pichingas.destroy',$m) }}" method="POST" data-confirm="¿Eliminar este registro?">@csrf @method('DELETE')<button class="text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-4"></i></button></form>@endif</td>
                        </tr>
                    @empty<tr><td colspan="6" class="py-8 text-center text-gray-400">No hay movimientos en esta fecha.</td></tr>@endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="tab==='tipos'" x-cloak class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between gap-3 mb-4"><div><h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="tags" class="size-4"></i> Catálogo de tipos</h3><p class="text-xs text-gray-500 mt-1">Los tipos con historial no se borran: se desactivan para conservar trazabilidad.</p></div></div>
            <div class="overflow-x-auto mb-5">
                <table class="w-full text-sm"><thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3 text-center">Disponible</th><th class="py-2 pr-3 text-center">Estado</th><th class="py-2 text-right">Acción</th></tr></thead><tbody>
                @forelse($tiposCatalogo as $t)
                    @php $stockTipo = (int)($disponiblePorTipo[$t->nombre] ?? 0); @endphp
                    <tr class="border-b last:border-0"><td class="py-2.5 pr-3 font-medium">{{ $t->nombre }}</td><td class="py-2.5 pr-3 text-center font-bold">{{ $stockTipo }}</td><td class="py-2.5 pr-3 text-center"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $t->activo ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">{{ $t->activo ? 'Activo' : 'Inactivo' }}</span></td><td class="py-2.5 text-right">@if(auth()->user()->esAdmin())<form action="{{ route('pichingas.tipo.estado',$t) }}" method="POST" class="inline">@csrf @method('PATCH')<button class="text-xs font-semibold {{ $t->activo ? 'text-amber-700' : 'text-emerald-700' }}">{{ $t->activo ? 'Desactivar' : 'Reactivar' }}</button></form>@endif</td></tr>
                @empty<tr><td colspan="4" class="py-8 text-center text-gray-400">No hay tipos registrados.</td></tr>@endforelse
                </tbody></table>
            </div>
            <form action="{{ route('pichingas.tipo') }}" method="POST" class="flex flex-wrap items-end gap-2 border-t pt-4">@csrf<div class="flex-1 min-w-[240px]"><label class="block text-xs font-medium text-gray-500 mb-1">Nuevo tipo</label><input type="text" name="nombre" required maxlength="255" placeholder="Ej. Pichinga 20 L azul" class="w-full rounded-lg border-gray-300 text-sm"></div><button class="inline-flex items-center gap-2 border border-azul-200 text-azul-800 hover:bg-azul-50 text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Agregar tipo</button></form>
        </div>

        <div x-show="tab==='mensaje'" x-cloak class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between mb-3"><div><h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="message-circle" class="size-4"></i> Mensaje del día</h3><p class="text-xs text-gray-500 mt-1">Resumen de lavados y existencia disponible.</p></div><div class="flex items-center gap-2"><button type="button" onclick="reiCopiar()" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="copy" class="size-4"></i> Copiar</button><a id="reiWa" href="#" target="_blank" class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="send" class="size-4"></i> WhatsApp</a></div></div>
            <textarea id="reiSms" oninput="reiAct()" class="w-full h-64 font-mono text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-lg p-3">{{ $sms }}</textarea>
        </div>
    </div>

    <script>
        function reiAct(){ document.getElementById('reiWa').href = 'https://wa.me/?text=' + encodeURIComponent(document.getElementById('reiSms').value); }
        function reiCopiar(){ navigator.clipboard.writeText(document.getElementById('reiSms').value).then(function(){ Swal.fire({icon:'success',title:'Copiado',timer:1000,showConfirmButton:false}); }); }
        reiAct();
    </script>
</x-app-layout>
