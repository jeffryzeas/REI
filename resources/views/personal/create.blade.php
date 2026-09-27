<x-app-layout title="Nuevo personal">
    <x-slot name="header">
        <div class="flex items-center gap-2"><i data-lucide="user-plus" class="size-5 text-azul-800"></i><div><h2 class="text-xl font-bold text-azul-950">Nuevo personal</h2><p class="text-xs text-gray-500 mt-0.5">Registre la información básica y los cargos de la persona.</p></div></div>
    </x-slot>
    <div class="max-w-4xl mx-auto"><div class="bg-white rounded-xl shadow p-6"><form action="{{ route('personal.store') }}" method="POST">@csrf @include('personal._form')</form></div></div>
</x-app-layout>
