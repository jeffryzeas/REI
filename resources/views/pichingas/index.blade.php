<x-app-layout title="Lavado de pichingas">
    <x-slot name="header">
        <div class="flex items-center gap-2"><i data-lucide="washing-machine" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Lavado de pichingas</h2></div>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-6" x-data="{ tab: 'registrar' }">
        {{-- Selector de fecha / responsable --}}
        <div class="bg-white rounded-xl shadow p-4">
            <form method="GET" class="flex flex-wrap items-end gap-3">
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-xs font-medium text-gray-500 mb-1">Responsable (para el mensaje)</label>
                    <select name="responsable" class="rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"><option value="">Todos</option>@foreach ($responsables as $r)<option value="{{ $r }}" @selected(request('responsable')===$r)>{{ $r }}</option>@endforeach</select>
                </div>
                <button class="inline-flex items-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="refresh-cw" class="size-4"></i> Ver</button>
            </form>
        </div>

        {{-- Pestañas --}}
        <div class="flex flex-wrap gap-1 bg-white rounded-xl shadow p-1">
            <button @click="tab='registrar'" :class="tab==='registrar' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="plus-circle" class="size-4"></i> Registrar</button>
            <button @click="tab='inventario'" :class="tab==='inventario' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="boxes" class="size-4"></i> Inventario</button>
            <button @click="tab='tipos'" :class="tab==='tipos' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="tags" class="size-4"></i> Tipos</button>
            <button @click="tab='mensaje'" :class="tab==='mensaje' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="message-circle" class="size-4"></i> Mensaje</button>
        </div>

        {{-- REGISTRAR --}}
        <div x-show="tab==='registrar'" x-cloak class="space-y-6">
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-4"><i data-lucide="plus-circle" class="size-4"></i> Lavado / salida <span class="text-xs font-normal text-gray-400">(suma al inventario)</span></h3>
                <form action="{{ route('pichingas.store') }}" method="POST" class="grid md:grid-cols-6 gap-3 items-end">
                    @csrf
                    <input type="hidden" name="cuenta" value="1">
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                    <div class="md:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Tipo de pichinga</label>
                        <select name="tipo" required class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
                            <option value="">— Elegí —</option>
                            @foreach ($tipos as $t)<option value="{{ $t->nombre }}">{{ $t->nombre }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Cantidad</label><input type="number" name="cantidad" required class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Movimiento</label><select name="movimiento" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"><option value="lavada">Lavada (entra)</option><option value="salida">Salida</option></select></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label><select name="responsable" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"><option value="">—</option>@foreach ($personal as $per)<option value="{{ $per->nombre }}">{{ $per->nombre }}</option>@endforeach</select></div>
                    <div class="md:col-span-6"><button class="inline-flex items-center justify-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Agregar</button></div>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border-l-4 border-amber-300">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-amber-700 mb-1"><i data-lucide="zap" class="size-4"></i> Ingreso simple del día</h3>
                <p class="text-xs text-gray-500 mb-4">Para cosas por debajera / pedidos específicos. Sale en el mensaje del día pero <strong>no suma al inventario</strong>.</p>
                <form action="{{ route('pichingas.store') }}" method="POST" class="grid md:grid-cols-6 gap-3 items-end">
                    @csrf
                    <input type="hidden" name="cuenta" value="0">
                    <input type="hidden" name="movimiento" value="lavada">
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ $fecha->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:border-amber-500 focus:ring-amber-500"></div>
                    <div class="md:col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Descripción (libre)</label><input type="text" name="tipo" required placeholder="Ej. Pichingas grandes, estañones..." class="w-full rounded-lg border-gray-300 text-sm focus:border-amber-500 focus:ring-amber-500"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Cantidad</label><input type="number" name="cantidad" required class="w-full rounded-lg border-gray-300 text-sm focus:border-amber-500 focus:ring-amber-500"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Responsable</label><select name="responsable" class="w-full rounded-lg border-gray-300 text-sm focus:border-amber-500 focus:ring-amber-500"><option value="">—</option>@foreach ($personal as $per)<option value="{{ $per->nombre }}">{{ $per->nombre }}</option>@endforeach</select></div>
                    <div class="md:col-span-6"><button class="inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Agregar</button></div>
                </form>
            </div>
        </div>

        {{-- INVENTARIO --}}
        <div x-show="tab==='inventario'" x-cloak class="grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="boxes" class="size-4"></i> Inventario por tipo</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3 text-center">Disponible</th></tr></thead>
                        <tbody>
                        @forelse ($inventario as $inv)
                            <tr class="border-b last:border-0"><td class="py-2 pr-3">{{ $inv->tipo }}</td><td class="py-2 pr-3 text-center font-bold text-azul-950">{{ (int)$inv->lavadas - (int)$inv->salidas }}</td></tr>
                        @empty
                            <tr><td colspan="2" class="py-6 text-center text-gray-400">Sin datos.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="history" class="size-4"></i> Movimientos del día</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Tipo</th><th class="py-2 pr-3 text-center">Cant.</th><th class="py-2 pr-3">Mov.</th><th class="py-2"></th></tr></thead>
                        <tbody>
                        @forelse ($movs as $m)
                            <tr class="border-b last:border-0">
                                <td class="py-2 pr-3">{{ $m->tipo }} @if(!$m->cuenta)<span class="text-[10px] bg-amber-50 text-amber-700 px-1.5 py-0.5 rounded-full">simple</span>@endif</td>
                                <td class="py-2 pr-3 text-center font-semibold">{{ $m->cantidad }}</td>
                                <td class="py-2 pr-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $m->movimiento === 'lavada' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ ucfirst($m->movimiento) }}</span></td>
                                <td class="py-2 text-right">@if(auth()->user()->esAdmin())<form action="{{ route('pichingas.destroy', $m) }}" method="POST" data-confirm="¿Eliminar?">@csrf @method('DELETE')<button class="text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-3.5"></i></button></form>@endif</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-gray-400">Sin movimientos hoy.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TIPOS --}}
        <div x-show="tab==='tipos'" x-cloak class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="tags" class="size-4"></i> Tipos de pichinga (fijos)</h3>
            <div class="flex flex-wrap gap-2 mb-4">
                @forelse ($tipos as $t)
                    <span class="inline-flex items-center gap-2 bg-azul-50 text-azul-800 text-xs font-semibold px-3 py-1.5 rounded-full">{{ $t->nombre }}
                        @if(auth()->user()->esAdmin())<form action="{{ route('pichingas.tipo.borrar', $t) }}" method="POST" data-confirm="¿Eliminar tipo?" class="inline">@csrf @method('DELETE')<button class="text-red-400 hover:text-red-600"><i data-lucide="x" class="size-3"></i></button></form>@endif
                    </span>
                @empty
                    <span class="text-sm text-gray-400">No hay tipos aún. Agregá el primero →</span>
                @endforelse
            </div>
            <form action="{{ route('pichingas.tipo') }}" method="POST" class="flex flex-wrap items-end gap-2">
                @csrf
                <div class="flex-1 min-w-[220px]"><input type="text" name="nombre" required placeholder="Nuevo tipo (ej. Cuadrada grande azul)" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                <button class="inline-flex items-center gap-2 border border-azul-200 text-azul-800 hover:bg-azul-50 text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Agregar tipo</button>
            </form>
        </div>

        {{-- MENSAJE --}}
        <div x-show="tab==='mensaje'" x-cloak class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="message-circle" class="size-4"></i> Mensaje de pichingas</h3>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="reiCopiar()" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="copy" class="size-4"></i> Copiar</button>
                    <a id="reiWa" href="#" target="_blank" class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="send" class="size-4"></i> WhatsApp</a>
                </div>
            </div>
            <textarea id="reiSms" oninput="reiAct()" class="w-full h-64 font-mono text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded-lg p-3">{{ $sms }}</textarea>
        </div>
    </div>

    <script>
        function reiAct(){ document.getElementById('reiWa').href = 'https://wa.me/?text=' + encodeURIComponent(document.getElementById('reiSms').value); }
        function reiCopiar(){ navigator.clipboard.writeText(document.getElementById('reiSms').value).then(function(){ Swal.fire({icon:'success',title:'Copiado',timer:1000,showConfirmButton:false}); }); }
        reiAct();
    </script>
</x-app-layout>
