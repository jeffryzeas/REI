@if ($errors->any())<div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<div class="space-y-6">
    <section>
        <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-4"><i data-lucide="building-2" class="size-4"></i> Identificación</h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Nombre del cliente <span class="text-red-500">*</span></label><input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required placeholder="Ej. Empresa Industrial S. A." class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Persona de contacto</label><input type="text" name="contacto" value="{{ old('contacto', $cliente->contacto) }}" placeholder="Nombre completo" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Estado</label><label class="flex items-center gap-3 rounded-lg border border-gray-200 px-3 py-2.5 bg-gray-50"><input type="checkbox" name="activo" value="1" @checked(old('activo', $cliente->activo ?? true)) class="rounded text-azul-600 focus:ring-azul-600"><span class="text-sm text-gray-700">Cliente activo</span></label></div>
        </div>
    </section>

    <section>
        <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-4"><i data-lucide="contact" class="size-4"></i> Contacto</h3>
        <div class="grid md:grid-cols-2 gap-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label><input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" placeholder="Ej. 8888-8888" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Correo</label><input type="email" name="email" value="{{ old('email', $cliente->email) }}" placeholder="contacto@empresa.com" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
            <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label><input type="text" name="direccion" value="{{ old('direccion', $cliente->direccion) }}" placeholder="Dirección completa" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
        </div>
    </section>

    <section>
        <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-4"><i data-lucide="notebook-pen" class="size-4"></i> Notas internas</h3>
        <textarea name="notas" rows="3" placeholder="Información útil para futuras operaciones…" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">{{ old('notas', $cliente->notas) }}</textarea>
    </section>
</div>

<div class="flex justify-end gap-3 mt-7 pt-5 border-t">
    <a href="{{ $cliente->exists ? route('clientes.show',$cliente) : route('clientes.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
    <button class="inline-flex items-center gap-2 px-6 py-2.5 bg-azul-800 hover:bg-oro-500 text-white rounded-lg font-semibold"><i data-lucide="save" class="size-4"></i> Guardar cliente</button>
</div>
