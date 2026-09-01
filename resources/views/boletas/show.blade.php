<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-blue-900 leading-tight">Boleta {{ $boleta->numero }}</h2>
            <div class="space-x-2">
                <a href="{{ route('boletas.edit', $boleta) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">Editar</a>
                <a href="{{ route('boletas.index') }}" class="px-4 py-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 text-sm">Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <dl class="grid md:grid-cols-3 gap-4 text-sm">
                    <div><dt class="text-gray-500">Nombre</dt><dd class="font-medium">{{ $boleta->nombre ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Fecha</dt><dd class="font-medium">{{ optional($boleta->fecha)->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-gray-500">Movimiento</dt><dd><x-badge :color="$boleta->movimiento === 'entrada' ? 'green' : 'amber'">{{ ucfirst($boleta->movimiento) }}</x-badge></dd></div>
                    <div><dt class="text-gray-500">Dirección</dt><dd class="font-medium">{{ $boleta->direccion ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Responsable</dt><dd class="font-medium">{{ $boleta->responsable ?? '—' }}</dd></div>
                </dl>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-sm font-semibold text-blue-800 uppercase mb-3">Detalle de envases</h3>
                <table class="min-w-full text-sm">
                    <thead class="bg-blue-50 text-blue-800">
                        <tr><th class="px-3 py-2 text-left">Detalle</th><th class="px-3 py-2">Cant.</th><th class="px-3 py-2">Entrega</th><th class="px-3 py-2">Recolección</th><th class="px-3 py-2">Peso</th><th class="px-3 py-2">Otro</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($boleta->detalles ?? [] as $d)
                            <tr>
                                <td class="px-3 py-2">{{ $d['item'] }}</td>
                                <td class="px-3 py-2 text-center font-medium">{{ $d['cant'] }}</td>
                                <td class="px-3 py-2 text-center">{{ $d['entrega'] ?? '' }}</td>
                                <td class="px-3 py-2 text-center">{{ $d['recoleccion'] ?? '' }}</td>
                                <td class="px-3 py-2 text-center">{{ $d['peso'] ?? '' }}</td>
                                <td class="px-3 py-2 text-center">{{ $d['otro'] ?? '' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-3 py-6 text-center text-gray-400">Sin líneas de detalle.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-xs font-semibold text-gray-500 mb-1">POR RECICLAJE DE ENVASES</p>
                    <p class="font-medium">{{ $boleta->firma_reciclaje_nombre ?? '—' }}</p>
                    <p class="text-sm text-gray-500">Céd: {{ $boleta->firma_reciclaje_cedula ?? '—' }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-xs font-semibold text-gray-500 mb-1">POR EL CLIENTE</p>
                    <p class="font-medium">{{ $boleta->firma_cliente_nombre ?? '—' }}</p>
                    <p class="text-sm text-gray-500">Céd: {{ $boleta->firma_cliente_cedula ?? '—' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
