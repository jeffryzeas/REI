<x-app-layout title="Nuevo solvente">
    <x-slot name="header"><div class="flex items-center gap-2"><i data-lucide="plus" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Nuevo estañón de solvente</h2></div></x-slot>
    <div class="max-w-3xl mx-auto"><div class="bg-white rounded-xl shadow p-6"><form action="{{ route('solventes.store') }}" method="POST">@csrf @include('solventes._form')</form></div></div>
</x-app-layout>
