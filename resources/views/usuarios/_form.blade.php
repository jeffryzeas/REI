@if ($errors->any())<div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<div class="grid md:grid-cols-2 gap-4 mb-6">
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Nombre completo <span class="text-red-500">*</span></label><input type="text" name="name" value="{{ old('name', $usuario->name) }}" required placeholder="Ej. Jeffry Zeas" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Usuario (para entrar) <span class="text-red-500">*</span></label>
        <div class="relative"><i data-lucide="at-sign" class="absolute left-3 top-3 size-4 text-gray-400"></i>
            <input type="text" name="username" value="{{ old('username', $usuario->username) }}" required placeholder="ej. jeffryzeas" class="w-full rounded-lg border-gray-300 pl-9 focus:border-azul-600 focus:ring-azul-600">
        </div>
    </div>
    <div><label class="block text-sm font-medium text-gray-700 mb-1">Correo (solo contacto)</label><input type="email" name="email" value="{{ old('email', $usuario->email) }}" placeholder="correo@rei.cr (opcional)" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña @if($usuario->exists)<span class="text-gray-400 text-xs">(dejar vacío para no cambiar)</span>@else<span class="text-red-500">*</span>@endif</label>
        <input type="password" name="password" {{ $usuario->exists ? '' : 'required' }} class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
        <select name="role" id="rolSelect" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
            <option value="user" @selected(old('role', $usuario->role) === 'user')>Usuario (permisos limitados)</option>
            <option value="admin" @selected(old('role', $usuario->role) === 'admin')>Administrador (todo)</option>
        </select>
    </div>
    <div><label class="inline-flex items-center gap-2 mt-7"><input type="checkbox" name="activo" value="1" @checked(old('activo', $usuario->activo ?? true)) class="rounded text-azul-600 focus:ring-azul-600"><span class="text-sm text-gray-700">Usuario activo</span></label></div>
</div>

<div id="bloquePermisos">
    <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="shield-check" class="size-4"></i> Permisos de módulos</h3>
    <p class="text-xs text-gray-500 mb-3">Marcá a qué módulos puede entrar este usuario. (Los administradores entran a todo.)</p>
    @php $permisosActuales = old('permisos', $usuario->permisos ?? []); @endphp
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-2">
        @foreach (\App\Models\User::MODULOS as $clave => $etiqueta)
            <label class="flex items-center gap-2 border rounded-lg px-3 py-2 hover:bg-gray-50 cursor-pointer">
                <input type="checkbox" name="permisos[]" value="{{ $clave }}" @checked(in_array($clave, $permisosActuales)) class="rounded text-azul-600 focus:ring-azul-600">
                <span class="text-sm text-gray-700">{{ $etiqueta }}</span>
            </label>
        @endforeach
    </div>
</div>

<div class="flex justify-end gap-3 mt-6">
    <a href="{{ route('usuarios.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
    <button class="inline-flex items-center gap-2 px-6 py-2.5 bg-azul-800 hover:bg-oro-500 text-white rounded-lg font-semibold"><i data-lucide="save" class="size-4"></i> Guardar usuario</button>
</div>

<script>
    (function(){
        const rol = document.getElementById('rolSelect');
        const bloque = document.getElementById('bloquePermisos');
        function actualizar(){ bloque.style.opacity = rol.value === 'admin' ? '0.4' : '1'; }
        rol.addEventListener('change', actualizar); actualizar();
    })();
</script>
