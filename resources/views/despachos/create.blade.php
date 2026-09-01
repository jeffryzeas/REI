<x-app-layout title="Nuevo Despacho">
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i data-lucide="truck" class="size-5 text-oro-500"></i>
            <h2 class="text-xl font-bold text-azul-950">Nuevo Despacho</h2>
        </div>
        <p class="text-gray-500 text-sm mt-1">Al guardar se crean la Orden de Trabajo, el Certificado y la Etiqueta. La cantidad se define al llenar.</p>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('despachos.store') }}" method="POST" class="bg-white rounded-xl shadow p-6 space-y-6">
            @csrf
            @if ($errors->any())
                <div class="rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            {{-- Viaje, fecha y documentos (obligatorios) --}}
            <div>
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="route" class="size-4"></i> Viaje y documentos</h3>
                <div class="grid md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">N.° de viaje <span class="text-red-500">*</span></label>
                        <input type="number" name="numero_viaje" value="{{ old('numero_viaje', $despacho->numero_viaje) }}" min="1" required class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha <span class="text-red-500">*</span></label>
                        <input type="date" name="fecha" value="{{ old('fecha', optional($despacho->fecha)->format('Y-m-d')) }}" required class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Factura N.° <span class="text-red-500">*</span></label>
                        <input type="text" name="factura" value="{{ old('factura') }}" required placeholder="Ej. 1940" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Orden de compra <span class="text-red-500">*</span></label>
                        <input type="text" name="orden_compra" value="{{ old('orden_compra') }}" required placeholder="Ej. 4500286739" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                    </div>
                </div>
            </div>

            {{-- Cliente (autollena contacto, teléfono y dirección) --}}
            <div>
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="building-2" class="size-4"></i> Cliente</h3>
                @if($clientes->isEmpty())
                    <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">No hay clientes registrados. <a href="{{ route('clientes.create') }}" class="font-semibold underline">Registrá uno primero</a>.</div>
                @else
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cliente <span class="text-red-500">*</span></label>
                            <select name="cliente" id="selCliente" required class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                                <option value="">— Elegí un cliente —</option>
                                @foreach($clientes as $cli)
                                    <option value="{{ $cli->nombre }}"
                                        data-contacto="{{ $cli->contacto }}" data-telefono="{{ $cli->telefono }}" data-direccion="{{ $cli->direccion }}"
                                        @selected(old('cliente') === $cli->nombre)>{{ $cli->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Contacto</label>
                            <input type="text" name="contacto" id="inpContacto" value="{{ old('contacto') }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                            <input type="text" name="telefono" id="inpTelefono" value="{{ old('telefono') }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dirección de entrega</label>
                            <input type="text" name="direccion_entrega" id="inpDireccion" value="{{ old('direccion_entrega') }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                        </div>
                    </div>
                @endif
            </div>

            {{-- Transporte (del módulo) + quién recibe --}}
            <div>
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="truck" class="size-4"></i> Transporte</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Transporte</label>
                        <select id="selTransporte" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                            <option value="">— Elegí un transporte —</option>
                            @foreach($transportes as $tr)
                                <option value="{{ $tr->id }}" data-transportista="{{ $tr->transportista }}" data-conductor="{{ $tr->conductor }}" data-placa="{{ $tr->placa }}">{{ $tr->transportista }}{{ $tr->placa ? ' · '.$tr->placa : '' }}</option>
                            @endforeach
                        </select>
                        @if($transportes->isEmpty())<p class="text-[11px] text-amber-600 mt-1">Registrá transportes en su módulo para elegirlos aquí.</p>@endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Recibe (cliente) <span class="text-gray-400 text-xs">— quién firma por el cliente</span></label>
                        <select name="recibe_cliente" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                            <option value="">— Elegí quién recibe —</option>
                            @foreach($receptores as $per)<option value="{{ $per->nombre }}" @selected(old('recibe_cliente') === $per->nombre)>{{ $per->nombre }}{{ $per->puesto ? ' ('.(\App\Models\Personal::puestos()[$per->puesto] ?? $per->puesto).')' : '' }}</option>@endforeach
                        </select>
                        <p class="text-[11px] text-gray-400 mt-1">Se registra en Personal (puesto "Receptor de Cliente").</p>
                    </div>
                </div>
                {{-- Vista de lo seleccionado + campos ocultos que se guardan --}}
                <div id="preTransporte" class="hidden mt-3 rounded-lg bg-azul-50 border border-azul-100 px-3 py-2 text-sm text-azul-950">
                    <span class="font-semibold">Transportista:</span> <span id="preT">—</span> ·
                    <span class="font-semibold">Conductor:</span> <span id="preC">—</span> ·
                    <span class="font-semibold">Placa:</span> <span id="preP">—</span>
                </div>
                <input type="hidden" name="transportista" id="hidT" value="{{ old('transportista') }}">
                <input type="hidden" name="conductor" id="hidC" value="{{ old('conductor') }}">
                <input type="hidden" name="placa" id="hidP" value="{{ old('placa') }}">
            </div>

            {{-- Producto / lote (sin cantidad) --}}
            <div>
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="package" class="size-4"></i> Producto y lote</h3>
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de envase</label>
                        <select name="tipo_envase" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                            <option value="metalico">Tambor Metálico</option>
                            <option value="plastico">Tambor Plástico</option>
                            <option value="ibc">Tanqueta IBC</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Capacidad</label>
                        <input type="text" name="capacidad" value="{{ old('capacidad', '200 L') }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Calibre (mm)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-xs font-bold text-gray-400">BV-</span>
                            <input type="number" step="0.1" name="calibre_mm" value="{{ old('calibre_mm') }}" placeholder="1.8" class="w-full rounded-lg border-gray-300 pl-10 focus:border-azul-600 focus:ring-azul-600">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('despachos.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
                <button class="inline-flex items-center gap-2 px-6 py-2.5 bg-oro-500 hover:bg-oro-700 text-white rounded-lg font-semibold"><i data-lucide="save" class="size-4"></i> Registrar despacho</button>
            </div>
        </form>
    </div>

    <script>
        // Autollenar contacto/teléfono/dirección al elegir cliente
        (function(){
            var sel = document.getElementById('selCliente');
            if (!sel) return;
            sel.addEventListener('change', function(){
                var o = sel.options[sel.selectedIndex];
                var c = document.getElementById('inpContacto');
                var t = document.getElementById('inpTelefono');
                var d = document.getElementById('inpDireccion');
                if (c) c.value = o.getAttribute('data-contacto') || '';
                if (t) t.value = o.getAttribute('data-telefono') || '';
                if (d) d.value = o.getAttribute('data-direccion') || '';
                [c,t,d].forEach(function(el){ if(el){ el.dispatchEvent(new Event('input')); } });
            });
        })();

        // Autollenar transporte (transportista, conductor, placa) al elegir del módulo
        (function(){
            var sel = document.getElementById('selTransporte');
            if (!sel) return;
            function pintar(){
                var o = sel.options[sel.selectedIndex];
                var t = o.getAttribute('data-transportista') || '';
                var c = o.getAttribute('data-conductor') || '';
                var p = o.getAttribute('data-placa') || '';
                document.getElementById('hidT').value = t;
                document.getElementById('hidC').value = c;
                document.getElementById('hidP').value = p;
                document.getElementById('preT').textContent = t || '—';
                document.getElementById('preC').textContent = c || '—';
                document.getElementById('preP').textContent = p || '—';
                document.getElementById('preTransporte').classList.toggle('hidden', !sel.value);
            }
            sel.addEventListener('change', pintar);
        })();
    </script>
</x-app-layout>
