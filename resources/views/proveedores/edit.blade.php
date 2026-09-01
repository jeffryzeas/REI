<x-app-layout title="Editar proveedor">
    <x-slot name="header"><div class="flex items-center gap-2"><i data-lucide="pencil" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Editar proveedor</h2></div></x-slot>
    <div class="max-w-3xl mx-auto"><div class="bg-white rounded-xl shadow p-6"><form action="{{ route('proveedores.update', $proveedor) }}" method="POST">@csrf @method('PUT') @include('proveedores._form')</form></div></div>
</x-app-layout>
