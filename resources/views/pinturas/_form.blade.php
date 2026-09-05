@if ($errors->any())<div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<div class="grid md:grid-cols-2 gap-4">
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Código</label><input type="text" name="codigo" value="{{ old('codigo', $pintura->codigo) }}" placeholder="Ej. PINT-AZUL (lo ponés vos)" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Nombre <span class="text-red-500">*</span></label><input type="text" name="nombre" value="{{ old('nombre', $pintura->nombre) }}" required placeholder="Ej. Pintura Azul GTM" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Color</label><input type="text" name="color" value="{{ old('color', $pintura->color) }}" placeholder="Ej. Azul" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Cubetas totales (entrada)</label><input type="number" step="0.01" name="cubetas_total" value="{{ old('cubetas_total', $pintura->cubetas_total) }}" placeholder="Ej. 10" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Avisar cuando baje de (cubetas)</label><input type="number" step="0.01" name="alerta_minima" value="{{ old('alerta_minima', $pintura->alerta_minima) }}" placeholder="1" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
</div>
<div class="flex justify-end gap-3 mt-6">
    <a href="{{ route('pinturas.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
    <button class="inline-flex items-center gap-2 px-6 py-2.5 bg-azul-800 hover:bg-oro-500 text-white rounded-lg font-semibold"><i data-lucide="save" class="size-4"></i> Guardar</button>
</div>
