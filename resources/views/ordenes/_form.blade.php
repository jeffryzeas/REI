@php
    $servicios = old('servicios', $orden->servicios ?? []);
    $equipos   = old('equipos', $orden->equipos ?? []);
    $desechos  = old('desechos', $orden->desechos ?? []);
    $epp       = old('epp', $orden->epp ?? []);
    $entregar  = old('cliente_entregar', $orden->cliente_entregar ?? []);
@endphp

@if ($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<!-- ===== CÓDIGO (solo viaje y fecha lo actualizan) ===== -->
<div class="rounded-xl border-2 border-oro-500/40 bg-oro-500/5 p-4 mb-6">
    <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="hash" class="size-4"></i> Código del lote (se arma con viaje y fecha)</h3>
    <div class="grid md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">N.° de viaje</label>
            <input type="number" name="numero_viaje" min="1" value="{{ old('numero_viaje', $orden->numero_viaje) }}" placeholder="Ej. 5" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
            <input type="date" name="fecha" value="{{ old('fecha', optional($orden->fecha)->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Código de lote (automático)</label>
            <div class="w-full rounded-lg border border-azul-100 bg-white px-3 py-2 font-mono text-sm text-azul-950">{{ $orden->codigo_lote ?? '(se genera al guardar)' }}</div>
        </div>
    </div>
    <p class="text-[11px] text-gray-500 mt-2">Al guardar, el código se reconstruye y se actualiza también en el Certificado y la Etiqueta.</p>
</div>

<!-- ===== INFORMACIÓN GENERAL ===== -->
<h3 class="text-sm font-semibold text-azul-800 uppercase mb-3 border-b pb-2">Información General</h3>
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">N.° Orden de Trabajo</label>
        <div class="w-full rounded-lg border border-azul-100 bg-azul-50 px-3 py-2 font-mono text-sm text-azul-950">{{ $orden->numero ?? '(automático)' }}</div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Prioridad</label>
        <select name="prioridad" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
            @foreach (['alta' => 'Alta', 'media' => 'Media', 'baja' => 'Baja'] as $v => $t)
                <option value="{{ $v }}" @selected(old('prioridad', $orden->prioridad) === $v)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Cliente</label>
        <input type="text" name="cliente" value="{{ old('cliente', $orden->cliente) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Contacto</label>
        <input type="text" name="contacto" value="{{ old('contacto', $orden->contacto) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Orden de Compra</label>
        <input type="text" name="orden_compra" value="{{ old('orden_compra', $orden->orden_compra) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Responsable del Proceso</label>
        <input type="text" name="responsable" value="{{ old('responsable', $orden->responsable) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Supervisor</label>
        <input type="text" name="supervisor" value="{{ old('supervisor', $orden->supervisor) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
        <select name="estado" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            @foreach (['pendiente' => 'Pendiente', 'finalizada' => 'Finalizada', 'archivada' => 'Archivada'] as $v => $t)
                <option value="{{ $v }}" @selected(old('estado', $orden->estado) === $v)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
</div>

<!-- ===== INFORMACIÓN DEL LOTE ===== -->
<h3 class="text-sm font-semibold text-azul-800 uppercase mb-3 border-b pb-2">Información del Lote</h3>
<div class="grid md:grid-cols-3 gap-4 mb-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Envase</label>
        <select name="tipo_envase" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
            @foreach (['metalico' => 'Tambor Metálico', 'plastico' => 'Tambor Plástico', 'ibc' => 'Tanqueta IBC'] as $v => $t)
                <option value="{{ $v }}" @selected(old('tipo_envase', $orden->tipo_envase) === $v)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Capacidad</label>
        <input type="text" name="capacidad" value="{{ old('capacidad', $orden->capacidad) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Cant. procedencia</label>
        <input type="number" name="cant_procedencia" value="{{ old('cant_procedencia', $orden->cant_procedencia) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Cant. para procesar</label>
        <input type="number" name="cant_procesar" value="{{ old('cant_procesar', $orden->cant_procesar) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad</label>
        <input type="number" name="cantidad" value="{{ old('cantidad', $orden->cantidad) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-2">Cliente entregar</label>
    <div class="flex flex-wrap gap-4">
        @foreach (['Metal', 'Plásticos', 'Pichingas', 'Tanquetas', 'Cubetas'] as $op)
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="cliente_entregar[]" value="{{ $op }}" @checked(in_array($op, $entregar)) class="rounded text-blue-600 focus:ring-blue-500">
                <span class="text-sm">{{ $op }}</span>
            </label>
        @endforeach
    </div>
</div>

<!-- ===== SERVICIOS SOLICITADOS ===== -->
<h3 class="text-sm font-semibold text-blue-800 uppercase mb-3 border-b pb-2">Servicios Solicitados</h3>
<div class="grid md:grid-cols-2 gap-2 mb-4">
    @foreach (\App\Models\OrdenTrabajo::listaServicios() as $s)
        <label class="inline-flex items-center gap-2 py-1">
            <input type="checkbox" name="servicios[]" value="{{ $s }}" @checked(in_array($s, $servicios)) class="rounded text-blue-600 focus:ring-blue-500">
            <span class="text-sm text-gray-700">{{ $s }}</span>
        </label>
    @endforeach
</div>
<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-1">Observación</label>
    <input type="text" name="observacion_servicios" value="{{ old('observacion_servicios', $orden->observacion_servicios) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
</div>

<!-- ===== EQUIPO UTILIZADO ===== -->
<h3 class="text-sm font-semibold text-blue-800 uppercase mb-3 border-b pb-2">Equipo Utilizado</h3>
<div class="space-y-2 mb-6">
    @foreach (\App\Models\OrdenTrabajo::listaEquipos() as $eq)
        @php $val = $equipos[$eq] ?? []; @endphp
        <div class="grid md:grid-cols-3 gap-3 items-center">
            <span class="text-sm text-gray-700">{{ $eq }}</span>
            <input type="text" name="equipos[{{ $eq }}][codigo]" placeholder="Código" value="{{ $val['codigo'] ?? '' }}" class="rounded-lg border-gray-300 text-sm">
            <select name="equipos[{{ $eq }}][estado]" class="rounded-lg border-gray-300 text-sm">
                <option value="Bueno" @selected(($val['estado'] ?? 'Bueno') === 'Bueno')>Bueno</option>
                <option value="Requiere mantenimiento" @selected(($val['estado'] ?? '') === 'Requiere mantenimiento')>Requiere mantenimiento</option>
            </select>
        </div>
    @endforeach
</div>

<!-- ===== PARÁMETROS DEL PROCESO ===== -->
<h3 class="text-sm font-semibold text-blue-800 uppercase mb-3 border-b pb-2">Parámetros del Proceso</h3>
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Hora de inicio</label>
        <input type="time" name="hora_inicio" value="{{ old('hora_inicio', $orden->hora_inicio) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Hora de finalización</label>
        <input type="time" name="hora_fin" value="{{ old('hora_fin', $orden->hora_fin) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Presión de aire</label>
        <input type="text" name="presion_aire" value="{{ old('presion_aire', $orden->presion_aire) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Pintura utilizada</label>
        <input type="text" name="pintura" value="{{ old('pintura', $orden->pintura) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Thinner utilizado</label>
        <input type="text" name="thinner" value="{{ old('thinner', $orden->thinner) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
</div>

<!-- ===== DESECHOS GENERADOS ===== -->
<h3 class="text-sm font-semibold text-blue-800 uppercase mb-3 border-b pb-2">Desechos Generados</h3>
<div class="space-y-2 mb-6">
    @foreach (\App\Models\OrdenTrabajo::listaDesechos() as $d)
        <div class="grid md:grid-cols-2 gap-3 items-center">
            <span class="text-sm text-gray-700">{{ $d }}</span>
            <input type="text" name="desechos[{{ $d }}]" placeholder="Cantidad" value="{{ $desechos[$d] ?? '' }}" class="rounded-lg border-gray-300 text-sm">
        </div>
    @endforeach
</div>

<!-- ===== SEGURIDAD Y SALUD (EPP) ===== -->
<h3 class="text-sm font-semibold text-blue-800 uppercase mb-3 border-b pb-2">Seguridad y Salud (EPP)</h3>
<div class="flex flex-wrap gap-4 mb-6">
    @foreach (\App\Models\OrdenTrabajo::listaEpp() as $item)
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="epp[]" value="{{ $item }}" @checked(in_array($item, $epp)) class="rounded text-blue-600 focus:ring-blue-500">
            <span class="text-sm">{{ $item }}</span>
        </label>
    @endforeach
</div>

<!-- ===== APROBACIONES ===== -->
<h3 class="text-sm font-semibold text-blue-800 uppercase mb-3 border-b pb-2">Aprobaciones</h3>
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Elaboró (Operador)</label>
        <input type="text" name="elaboro" value="{{ old('elaboro', $orden->elaboro) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Revisó (Inspector)</label>
        <input type="text" name="reviso" value="{{ old('reviso', $orden->reviso) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Aprobó (Supervisor)</label>
        <input type="text" name="aprobo" value="{{ old('aprobo', $orden->aprobo) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
</div>

<div class="flex justify-end gap-3">
    <a href="{{ route('ordenes.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
    <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">Guardar</button>
</div>
