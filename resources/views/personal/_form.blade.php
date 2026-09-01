@if ($errors->any())<div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<div class="grid md:grid-cols-2 gap-4">
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Nombre <span class="text-red-500">*</span></label><input type="text" name="nombre" value="{{ old('nombre', $persona->nombre) }}" required placeholder="Ej. Jeremy Solano" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Puesto</label>
        <select name="puesto" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
            <option value="">—</option>
            @foreach (\App\Models\Personal::puestos() as $k => $v)<option value="{{ $k }}" @selected(old('puesto', $persona->puesto) === $k)>{{ $v }}</option>@endforeach
        </select>
    </div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Cédula</label><input type="text" name="cedula" value="{{ old('cedula', $persona->cedula) }}" placeholder="Ej. 3-0456-0789" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label><input type="text" name="telefono" value="{{ old('telefono', $persona->telefono) }}" placeholder="Ej. 8888-8888" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Correo (contacto)</label><input type="email" name="email" value="{{ old('email', $persona->email) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div><label class="inline-flex items-center gap-2 mt-7"><input type="checkbox" name="activo" value="1" @checked(old('activo', $persona->activo ?? true)) class="rounded text-azul-600 focus:ring-azul-600"><span class="text-sm text-gray-700">Activo</span></label></div>
</div>
<div class="flex justify-end gap-3 mt-6">
    <a href="{{ route('personal.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
    <button class="inline-flex items-center gap-2 px-6 py-2.5 bg-azul-800 hover:bg-oro-500 text-white rounded-lg font-semibold"><i data-lucide="save" class="size-4"></i> Guardar</button>
</div>
