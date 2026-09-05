<x-app-layout title="Mensajes / SMS">
    <x-slot name="header">
        <div class="flex items-center gap-2"><i data-lucide="send" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Mensajes para WhatsApp</h2></div>
        <p class="text-gray-500 text-sm mt-1">Todos los mensajes en un solo lugar. Cada solvente muestra su estado actual (aunque hoy no haya tenido movimiento).</p>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        {{-- Accesos a los mensajes especiales --}}
        <div class="grid sm:grid-cols-2 gap-4">
            <a href="{{ route('resumen.dia') }}" class="bg-white rounded-xl shadow p-5 flex items-center gap-4 hover:shadow-md transition">
                <div class="size-12 rounded-xl bg-azul-800/10 flex items-center justify-center shrink-0"><i data-lucide="clipboard-list" class="size-5 text-azul-800"></i></div>
                <div><div class="font-bold text-azul-950">Resumen del día</div><div class="text-xs text-gray-500">Pintura + thinner + estañones lavados (SMS maestro)</div></div>
            </a>
            <a href="{{ route('pichingas.index') }}" class="bg-white rounded-xl shadow p-5 flex items-center gap-4 hover:shadow-md transition">
                <div class="size-12 rounded-xl bg-emerald-500/10 flex items-center justify-center shrink-0"><i data-lucide="washing-machine" class="size-5 text-emerald-600"></i></div>
                <div><div class="font-bold text-azul-950">Pichingas lavadas</div><div class="text-xs text-gray-500">Mensaje de lavado del día</div></div>
            </a>
        </div>

        {{-- SMS por cada solvente --}}
        <div>
            <h3 class="text-sm font-bold uppercase text-azul-800 mb-3">Consumo de solventes</h3>
            <div class="space-y-4">
            @forelse ($solventes as $s)
                @php $txt = $s->textoSms(); @endphp
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between p-4">
                        <div class="flex items-center gap-2"><i data-lucide="fuel" class="size-4 text-azul-800"></i><span class="font-semibold text-azul-950">{{ $s->nombre }}</span><span class="text-xs text-gray-400">· disponible {{ rtrim(rtrim(number_format($s->disponible(),2),'0'),'.') }} gal</span></div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="reiCopiarM('{{ $s->id }}')" class="inline-flex items-center gap-1 text-xs font-semibold text-azul-800 hover:text-oro-700 border border-gray-200 rounded-lg px-2 py-1"><i data-lucide="copy" class="size-3.5"></i> Copiar</button>
                            <a href="https://wa.me/?text={{ rawurlencode($txt) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-white bg-emerald-500 hover:bg-emerald-600 rounded-lg px-2 py-1"><i data-lucide="send" class="size-3.5"></i> WhatsApp</a>
                            <a href="{{ route('solventes.show', $s) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-azul-800 border border-gray-200 rounded-lg px-2 py-1"><i data-lucide="eye" class="size-3.5"></i> Abrir</a>
                        </div>
                    </div>
                    <pre id="sms{{ $s->id }}" class="hidden">{{ $txt }}</pre>
                </div>
            @empty
                <div class="bg-white rounded-xl shadow p-8 text-center text-gray-400">No hay solventes activos.</div>
            @endforelse
            </div>
        </div>
    </div>

    <script>
        function reiCopiarM(id){
            var t = document.getElementById('sms'+id).textContent;
            navigator.clipboard.writeText(t).then(function(){ Swal.fire({icon:'success',title:'Copiado',timer:1000,showConfirmButton:false}); });
        }
    </script>
</x-app-layout>
