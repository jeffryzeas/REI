@if ($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="grid md:grid-cols-2 gap-4 mb-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Orden de Trabajo</label>
        <select name="orden_trabajo_id" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="">— sin vincular —</option>
            @foreach ($ordenes as $o)
                <option value="{{ $o->id }}" @selected(old('orden_trabajo_id', $etiqueta->orden_trabajo_id) == $o->id)>{{ $o->numero }} · {{ $o->cliente }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de entrega</label>
        <input type="date" name="fecha_entrega" value="{{ old('fecha_entrega', optional($etiqueta->fecha_entrega)->format('Y-m-d')) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Proveedor</label>
        <input type="text" name="proveedor" value="{{ old('proveedor', $etiqueta->proveedor) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Empresa</label>
        <input type="text" name="empresa" value="{{ old('empresa', $etiqueta->empresa) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Código OT</label>
        <input type="text" name="codigo_ot" value="{{ old('codigo_ot', $etiqueta->codigo_ot) }}" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Calibre (mm)</label>
        <div class="relative">
            <span class="absolute left-3 top-2.5 text-xs font-bold text-gray-400">BV-</span>
            <input type="number" step="0.1" name="calibre_mm" value="{{ old('calibre_mm', $etiqueta->calibreMm()) }}" placeholder="1.8" class="w-full rounded-lg border-gray-300 pl-10 focus:border-azul-600 focus:ring-azul-600">
        </div>
        <p class="text-[11px] text-gray-400 mt-1">Queda como <strong>BV-1.8mm</strong>. Actual: {{ $etiqueta->calibre ?? '—' }}</p>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">N.° de Lote</label>
        <input type="text" name="numero_lote" value="{{ old('numero_lote', $etiqueta->numero_lote) }}" placeholder="Ej. REI-20260819-002" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
</div>

<div class="flex justify-end gap-3">
    <a href="{{ route('etiquetas.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
    <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">Guardar</button>
</div>
