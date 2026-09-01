<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-blue-900 leading-tight">Editar Etiqueta</h2></x-slot>
    <div class="py-8"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('etiquetas.update', $etiqueta) }}" method="POST">@csrf @method('PUT') @include('etiquetas._form')</form>
    </div></div></div>
</x-app-layout>
