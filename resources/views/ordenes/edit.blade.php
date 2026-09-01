<x-app-layout title="Llenar Orden de Trabajo">
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-2">
                <i data-lucide="clipboard-pen" class="size-5 text-azul-800"></i>
                <h2 class="text-xl font-bold text-azul-950">Llenar Orden {{ $orden->numero }}</h2>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $orden->estado === 'finalizada' ? 'bg-emerald-100 text-emerald-700' : ($orden->estado === 'archivada' ? 'bg-gray-200 text-gray-600' : 'bg-amber-100 text-amber-700') }}">
                Estado: {{ strtoupper($orden->estado) }}
            </span>
        </div>
        <p class="text-gray-500 text-sm mt-1">Completá los datos del proceso. Solo el <strong>viaje</strong> y la <strong>fecha</strong> cambian el código.</p>
    </x-slot>
    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-xl shadow p-6">
            <form action="{{ route('ordenes.update', $orden) }}" method="POST">
                @csrf @method('PUT')
                @include('ordenes._form')
            </form>
        </div>
    </div>
</x-app-layout>
