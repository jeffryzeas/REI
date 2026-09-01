@php
    // Mapa item => detalle guardado, para precargar en edición
    $guardados = collect($boleta->detalles ?? [])->keyBy('item');
@endphp

@if ($errors->any())
    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="grid md:grid-cols-3 gap-5 mb-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">N.° de Boleta</label>
        <input type="text" name="numero" value="{{ old('numero', $boleta->numero) }}"
               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
        <input type="date" name="fecha" value="{{ old('fecha', optional($boleta->fecha)->format('Y-m-d')) }}"
               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Movimiento</label>
        <select name="movimiento" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="entrada" @selected(old('movimiento', $boleta->movimiento) === 'entrada')>Entrada</option>
            <option value="salida"  @selected(old('movimiento', $boleta->movimiento) === 'salida')>Salida</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $boleta->nombre) }}"
               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
        <input type="text" name="direccion" value="{{ old('direccion', $boleta->direccion) }}"
               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Responsable</label>
        <input type="text" name="responsable" value="{{ old('responsable', $boleta->responsable) }}"
               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
</div>

<h3 class="text-sm font-semibold text-blue-800 uppercase mb-2">Detalle de envases</h3>
<div class="overflow-x-auto border rounded-lg mb-6">
    <table class="min-w-full text-sm">
        <thead class="bg-blue-50 text-blue-800">
            <tr>
                <th class="px-3 py-2 text-left">Detalle</th>
                <th class="px-3 py-2 w-20">Cant.</th>
                <th class="px-3 py-2 w-28">Entrega</th>
                <th class="px-3 py-2 w-28">Recolección</th>
                <th class="px-3 py-2 w-24">Peso</th>
                <th class="px-3 py-2 w-24">Otro</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach (\App\Models\Boleta::tiposEnvase() as $i => $tipo)
                @php $g = $guardados->get($tipo); @endphp
                <tr>
                    <td class="px-3 py-1.5 text-gray-700">{{ $tipo }}</td>
                    <td class="px-2 py-1"><input type="number" name="cant[{{ $i }}]" value="{{ old("cant.$i", $g['cant'] ?? '') }}" class="w-full rounded border-gray-300 text-sm"></td>
                    <td class="px-2 py-1"><input type="text" name="entrega[{{ $i }}]" value="{{ old("entrega.$i", $g['entrega'] ?? '') }}" class="w-full rounded border-gray-300 text-sm"></td>
                    <td class="px-2 py-1"><input type="text" name="recoleccion[{{ $i }}]" value="{{ old("recoleccion.$i", $g['recoleccion'] ?? '') }}" class="w-full rounded border-gray-300 text-sm"></td>
                    <td class="px-2 py-1"><input type="text" name="peso[{{ $i }}]" value="{{ old("peso.$i", $g['peso'] ?? '') }}" class="w-full rounded border-gray-300 text-sm"></td>
                    <td class="px-2 py-1"><input type="text" name="otro[{{ $i }}]" value="{{ old("otro.$i", $g['otro'] ?? '') }}" class="w-full rounded border-gray-300 text-sm"></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<h3 class="text-sm font-semibold text-blue-800 uppercase mb-2">Firmas</h3>
<div class="grid md:grid-cols-2 gap-5 mb-6">
    <div class="p-4 border rounded-lg bg-gray-50">
        <p class="text-xs font-semibold text-gray-500 mb-2">POR RECICLAJE DE ENVASES</p>
        <input type="text" name="firma_reciclaje_nombre" placeholder="Nombre" value="{{ old('firma_reciclaje_nombre', $boleta->firma_reciclaje_nombre) }}" class="w-full rounded-lg border-gray-300 mb-2 text-sm">
        <input type="text" name="firma_reciclaje_cedula" placeholder="N.° Cédula" value="{{ old('firma_reciclaje_cedula', $boleta->firma_reciclaje_cedula) }}" class="w-full rounded-lg border-gray-300 text-sm">
    </div>
    <div class="p-4 border rounded-lg bg-gray-50">
        <p class="text-xs font-semibold text-gray-500 mb-2">POR EL CLIENTE</p>
        <input type="text" name="firma_cliente_nombre" placeholder="Nombre" value="{{ old('firma_cliente_nombre', $boleta->firma_cliente_nombre) }}" class="w-full rounded-lg border-gray-300 mb-2 text-sm">
        <input type="text" name="firma_cliente_cedula" placeholder="N.° Cédula" value="{{ old('firma_cliente_cedula', $boleta->firma_cliente_cedula) }}" class="w-full rounded-lg border-gray-300 text-sm">
    </div>
</div>

<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
    <textarea name="observaciones" rows="2" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">{{ old('observaciones', $boleta->observaciones) }}</textarea>
</div>

<div class="flex justify-end gap-3">
    <a href="{{ route('boletas.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
    <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">Guardar</button>
</div>
