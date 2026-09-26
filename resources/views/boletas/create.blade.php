<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-900 leading-tight">Nueva Boleta de Requisición</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <form action="{{ route('boletas.store') }}" method="POST">
                    @csrf
                    @include('boletas._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
