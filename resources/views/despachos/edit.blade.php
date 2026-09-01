<x-app-layout title="Editar Despacho">
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-2"><i data-lucide="pencil" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Editar Despacho {{ $despacho->numero }}</h2></div>
            <a href="{{ route('despachos.llenar', $despacho) }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="clipboard-pen" class="size-4"></i> Volver a Llenar</a>
        </div>
        <p class="text-gray-500 text-sm mt-1">Acceso total: podés cambiar cualquier dato del despacho.</p>
    </x-slot>

    <div class="max-w-5xl mx-auto">
        <form action="{{ route('despachos.update', $despacho) }}" method="POST" class="bg-white rounded-xl shadow p-6">
            @csrf @method('PUT')
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            {{-- Códigos (viaje y fecha los actualizan) --}}
            <div class="rounded-xl border-2 border-oro-500/40 bg-oro-500/5 p-4 mb-6">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="hash" class="size-4"></i> Códigos (viaje y fecha los actualizan)</h3>
                <div class="grid md:grid-cols-4 gap-4">
                    <div class="bg-white border border-azul-100 rounded-lg px-3 py-2"><div class="text-[11px] uppercase text-azul-800 font-bold">Código</div><div class="font-mono text-sm">{{ $despacho->codigo }}</div></div>
                    <div class="bg-white border border-azul-100 rounded-lg px-3 py-2"><div class="text-[11px] uppercase text-azul-800 font-bold">N.° Registro</div><div class="font-mono text-xs">{{ $despacho->numero }}</div></div>
                    <div>
                        <label class="block text-[11px] uppercase text-azul-800 font-bold mb-1">N.° Viaje</label>
                        <input type="number" name="numero_viaje" min="1" value="{{ old('numero_viaje', $despacho->numero_viaje) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase text-azul-800 font-bold mb-1">Fecha</label>
                        <input type="date" name="fecha" value="{{ old('fecha', optional($despacho->fecha)->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                    </div>
                </div>
            </div>

            {{-- Documentos --}}
            <div class="grid md:grid-cols-3 gap-4 mb-6">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Factura N.°</label><input type="text" name="factura" value="{{ old('factura', $despacho->factura) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Orden de compra</label><input type="text" name="orden_compra" value="{{ old('orden_compra', $despacho->orden_compra) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Hora de salida</label><input type="time" name="hora_salida" value="{{ old('hora_salida', $despacho->hora_salida) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
            </div>

            {{-- Cliente (autollena) --}}
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="building-2" class="size-4"></i> Cliente</h3>
            <div class="grid md:grid-cols-2 gap-4 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cliente</label>
                    <select name="cliente" id="selCliente" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                        <option value="">— Elegí un cliente —</option>
                        @foreach($clientes as $cli)
                            <option value="{{ $cli->nombre }}" data-contacto="{{ $cli->contacto }}" data-telefono="{{ $cli->telefono }}" data-direccion="{{ $cli->direccion }}" @selected(old('cliente', $despacho->cliente) === $cli->nombre)>{{ $cli->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Contacto</label><input type="text" name="contacto" id="inpContacto" value="{{ old('contacto', $despacho->contacto) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label><input type="text" name="telefono" id="inpTelefono" value="{{ old('telefono', $despacho->telefono) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Dirección de entrega</label><input type="text" name="direccion_entrega" id="inpDireccion" value="{{ old('direccion_entrega', $despacho->direccion_entrega) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
            </div>

            {{-- Transporte (con placa en editar) --}}
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="truck" class="size-4"></i> Transporte</h3>
            <div class="grid md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transportista</label>
                    <select name="transportista" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                        <option value="">— Elegí —</option>
                        @foreach($choferes as $per)<option value="{{ $per->nombre }}" @selected(old('transportista', $despacho->transportista) === $per->nombre)>{{ $per->nombre }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Chofer / Conductor</label>
                    <select name="conductor" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                        <option value="">— Elegí un chofer —</option>
                        @foreach($choferes as $per)<option value="{{ $per->nombre }}" @selected(old('conductor', $despacho->conductor) === $per->nombre)>{{ $per->nombre }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Placa del vehículo</label><input type="text" name="placa" value="{{ old('placa', $despacho->placa) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
            </div>

            @include('despachos._hoja2')
        </form>
    </div>

    <script>
        (function(){
            var sel = document.getElementById('selCliente');
            if (!sel) return;
            sel.addEventListener('change', function(){
                var o = sel.options[sel.selectedIndex];
                var c = document.getElementById('inpContacto'), t = document.getElementById('inpTelefono'), d = document.getElementById('inpDireccion');
                if (c) c.value = o.getAttribute('data-contacto') || '';
                if (t) t.value = o.getAttribute('data-telefono') || '';
                if (d) d.value = o.getAttribute('data-direccion') || '';
            });
        })();
    </script>
</x-app-layout>
