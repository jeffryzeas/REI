<x-app-layout title="Cambiar contraseña">
    <x-slot name="header">
        <div class="flex items-center gap-2"><i data-lucide="key-round" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Cambiar mi contraseña</h2></div>
    </x-slot>
    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-xl shadow p-6">
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña actual</label>
                    <input type="password" name="current_password" required class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña nueva</label>
                    <input type="password" name="password" required minlength="6" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Repetir contraseña nueva</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
                </div>
                <div class="flex justify-end">
                    <button class="inline-flex items-center gap-2 px-6 py-2.5 bg-azul-800 hover:bg-oro-500 text-white rounded-lg font-semibold"><i data-lucide="save" class="size-4"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
