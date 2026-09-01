<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-blue-900 leading-tight">Editar Certificado {{ $certificado->consecutivo }}</h2></x-slot>
    <div class="py-8"><div class="max-w-4xl mx-auto sm:px-6 lg:px-8"><div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('certificados.update', $certificado) }}" method="POST">@csrf @method('PUT') @include('certificados._form')</form>
    </div></div></div>
</x-app-layout>
