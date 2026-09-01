@php $verif = old('verificacion', $despacho->verificacion ?? []); @endphp

{{-- Cantidad final (se carga al certificado) --}}
<div class="rounded-xl border-2 border-oro-500/40 bg-oro-500/5 p-4 mb-6">
    <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="package-check" class="size-4"></i> Cantidad final</h3>
    <div class="grid md:grid-cols-2 gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad de envases reacondicionados</label>
            <input type="number" name="cantidad" min="0" value="{{ old('cantidad', $despacho->ordenTrabajo->cantidad ?? '') }}" placeholder="Ej. 20" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
        </div>
        <p class="text-xs text-gray-500">Esta cantidad se carga automáticamente al <strong>Certificado</strong>.</p>
    </div>
</div>

{{-- Verificación de calidad (8 requisitos) --}}
<h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="clipboard-check" class="size-4"></i> Verificación de calidad</h3>
<div class="overflow-x-auto border rounded-lg mb-6">
    <table class="min-w-full text-sm">
        <thead class="bg-azul-50 text-azul-800"><tr><th class="px-3 py-2 text-left">Requisito</th><th class="px-3 py-2 w-16">Sí</th><th class="px-3 py-2 w-16">No</th><th class="px-3 py-2 text-left">Observaciones</th></tr></thead>
        <tbody class="divide-y divide-gray-100">
            @foreach (\App\Models\Despacho::listaRequisitos() as $i => $req)
                @php $v = $verif[$i] ?? []; $marca = $v['si'] ?? null; @endphp
                <tr>
                    <td class="px-3 py-2 text-gray-700">{{ $req }}</td>
                    <td class="px-3 py-2 text-center"><input type="radio" name="verificacion[{{ $i }}][si]" value="1" @checked($marca === '1' || $marca === 1) class="text-azul-600"></td>
                    <td class="px-3 py-2 text-center"><input type="radio" name="verificacion[{{ $i }}][si]" value="0" @checked($marca === '0' || $marca === 0) class="text-azul-600"></td>
                    <td class="px-2 py-1"><input type="text" name="verificacion[{{ $i }}][obs]" value="{{ $v['obs'] ?? '' }}" class="w-full rounded border-gray-300 text-sm"></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mb-6">
    <label class="inline-flex items-center gap-2">
        <input type="checkbox" name="doc_certificado" value="1" @checked(old('doc_certificado', $despacho->doc_certificado)) class="rounded text-azul-600 focus:ring-azul-600">
        <span class="text-sm text-gray-700">Certificado de Reacondicionamiento (CRI) entregado</span>
    </label>
</div>

{{-- Firmas --}}
<h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="pen-tool" class="size-4"></i> Aprobaciones (firman)</h3>
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div>
        <label class="flex items-center gap-1.5 text-sm font-medium text-gray-700 mb-1"><i data-lucide="recycle" class="size-4 text-azul-600"></i> Reciclaje Envases</label>
        <input type="text" name="firma_reciclaje" value="{{ old('firma_reciclaje', $despacho->firma_reciclaje) }}" placeholder="Ej. Berny" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
    </div>
    <div>
        <label class="flex items-center gap-1.5 text-sm font-medium text-gray-700 mb-1"><i data-lucide="building-2" class="size-4 text-azul-600"></i> Cliente</label>
        <input type="text" name="firma_cliente" value="{{ old('firma_cliente', $despacho->firma_cliente) }}" placeholder="Ej. Henry" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
    </div>
    <div>
        <label class="flex items-center gap-1.5 text-sm font-medium text-gray-700 mb-1"><i data-lucide="truck" class="size-4 text-azul-600"></i> Chofer</label>
        <input type="text" name="firma_chofer" value="{{ old('firma_chofer', $despacho->firma_chofer) }}" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600">
    </div>
</div>

{{-- Estado: botón visible para cambiarlo --}}
<h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 border-b pb-2 mb-3"><i data-lucide="flag" class="size-4"></i> Estado del despacho</h3>
<div class="flex flex-wrap gap-3 mb-6">
    @php $estAct = old('estado', $despacho->estado); @endphp
    <label class="cursor-pointer">
        <input type="radio" name="estado" value="parcial" class="peer sr-only" @checked($estAct === 'parcial')>
        <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border-2 border-gray-200 text-gray-600 peer-checked:border-amber-400 peer-checked:bg-amber-50 peer-checked:text-amber-700 font-semibold"><i data-lucide="truck" class="size-4"></i> En ruta (parcial)</span>
    </label>
    <label class="cursor-pointer">
        <input type="radio" name="estado" value="completo" class="peer sr-only" @checked($estAct === 'completo')>
        <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border-2 border-gray-200 text-gray-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 font-semibold"><i data-lucide="check-circle-2" class="size-4"></i> Terminado (completo)</span>
    </label>
</div>
<p class="text-xs text-gray-500 mb-6">Al marcar <strong>Terminado</strong>, el Certificado y la Orden de Trabajo quedan <strong>finalizados</strong> con la cantidad ingresada.</p>

<div class="flex justify-end gap-3">
    <a href="{{ route('despachos.show', $despacho) }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancelar</a>
    <button class="inline-flex items-center gap-2 px-6 py-2.5 bg-azul-800 hover:bg-oro-500 text-white rounded-lg font-semibold"><i data-lucide="save" class="size-4"></i> Guardar</button>
</div>
