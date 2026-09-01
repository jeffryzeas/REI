<x-app-layout title="Editar usuario">
    <x-slot name="header"><div class="flex items-center gap-2"><i data-lucide="pencil" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Editar usuario: {{ $usuario->username }}</h2></div></x-slot>
    <div class="max-w-4xl mx-auto"><div class="bg-white rounded-xl shadow p-6"><form action="{{ route('usuarios.update', $usuario) }}" method="POST">@csrf @method('PUT') @include('usuarios._form')</form></div></div>
</x-app-layout>
