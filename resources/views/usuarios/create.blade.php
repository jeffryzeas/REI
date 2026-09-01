<x-app-layout title="Nuevo usuario">
    <x-slot name="header"><div class="flex items-center gap-2"><i data-lucide="user-plus" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Nuevo usuario</h2></div></x-slot>
    <div class="max-w-4xl mx-auto"><div class="bg-white rounded-xl shadow p-6"><form action="{{ route('usuarios.store') }}" method="POST">@csrf @include('usuarios._form')</form></div></div>
</x-app-layout>
