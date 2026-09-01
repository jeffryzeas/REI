@if ($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<h3 class="text-sm font-semibold text-blue-800 uppercase mb-3 border-b pb-2">Datos del Certificado</h3>
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Consecutivo</label>
        <div class="w-full rounded-lg border border-azul-100 bg-azul-50 px-3 py-2 font-mono text-sm text-azul-950">{{ $certificado->consecutivo ?? '(automático)' }}</div>
        <p class="text-[11px] text-gray-400 mt-1">Lo genera el sistema.</p>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Orden de Trabajo</label>
        <select name="orden_trabajo_id" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="">— sin vincular —</option>
            @foreach ($ordenes as $o)
                <option value="{{ $o->id }}" @selected(old('orden_trabajo_id', $certificado->orden_trabajo_id) == $o->id)>{{ $o->numero }} · {{ $o->cliente }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
        <select name="estado" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="pendiente" @selected(old('estado', $certificado->estado) === 'pendiente')>Pendiente</option>
            <option value="emitido" @selected(old('estado', $certificado->estado) === 'emitido')>Emitido</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Cliente</label>
        <input type="text" name="cliente" value="{{ old('cliente', $certificado->cliente) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Lote</label>
        <input type="text" name="lote" value="{{ old('lote', $certificado->lote) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de entrega</label>
        <input type="date" name="fecha_entrega" value="{{ old('fecha_entrega', optional($certificado->fecha_entrega)->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
</div>

<h3 class="text-sm font-semibold text-blue-800 uppercase mb-3 border-b pb-2">Detalle de Envases</h3>
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
        <input type="text" name="tipo_envase" value="{{ old('tipo_envase', $certificado->tipo_envase) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Capacidad</label>
        <input type="text" name="capacidad" value="{{ old('capacidad', $certificado->capacidad) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad</label>
        <input type="number" name="cantidad" value="{{ old('cantidad', $certificado->cantidad) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-1">Declaración</label>
    <textarea name="declaracion" rows="2" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">{{ old('declaracion', $certificado->declaracion) }}</textarea>
</div>

<h3 class="text-sm font-semibold text-blue-800 uppercase mb-3 border-b pb-2">Firmas y Sellos</h3>
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Inspector de Calidad</label>
        <input type="text" name="inspector" value="{{ old('inspector', $certificado->inspector) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Gerente General</label>
        <input type="text" name="gerente" value="{{ old('gerente', $certificado->gerente) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Recibido por el Cliente</label>
        <input type="text" name="recibido_cliente" value="{{ old('recibido_cliente', $certificado->recibido_cliente) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
</div>

<div class="flex justify-end gap-3">
    <a href="{{ route('certificados.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
    <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">Guardar</button>
</div>
