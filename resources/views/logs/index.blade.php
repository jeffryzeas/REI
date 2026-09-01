<x-app-layout title="Registro de errores">
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-2"><i data-lucide="bug" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Registro de errores</h2></div>
            @if(!empty($errores))
            <form action="{{ route('logs.limpiar') }}" method="POST" onsubmit="return confirm('¿Limpiar todo el registro de errores?')">@csrf<button class="inline-flex items-center gap-2 border border-gray-300 hover:bg-red-50 hover:text-red-600 hover:border-red-200 text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="trash-2" class="size-4"></i> Limpiar todo</button></form>
            @endif
        </div>
        <p class="text-gray-500 text-sm mt-1">Los errores más recientes del sistema. Tocá "Copiar" en cualquiera y pegámelo si algo falla.</p>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-3">
        @forelse ($errores as $i => $e)
            @php
                $color = match($e['nivel']) {
                    'ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY' => 'red',
                    'WARNING' => 'amber',
                    'NOTICE', 'INFO' => 'azul',
                    default => 'gray',
                };
            @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex items-start gap-3 p-4">
                    <span class="mt-0.5 shrink-0 px-2 py-0.5 rounded-full text-[11px] font-bold
                        @if($color==='red') bg-red-50 text-red-600
                        @elseif($color==='amber') bg-amber-50 text-amber-700
                        @elseif($color==='azul') bg-azul-50 text-azul-800
                        @else bg-gray-100 text-gray-600 @endif">{{ $e['nivel'] }}</span>
                    <div class="min-w-0 flex-1">
                        <div class="text-sm text-gray-800 break-words">{{ $e['mensaje'] }}</div>
                        <div class="text-[11px] text-gray-400 mt-1 flex items-center gap-1"><i data-lucide="clock" class="size-3"></i> {{ $e['fecha'] }}</div>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" onclick="reiCopiar({{ $i }})" class="inline-flex items-center gap-1 text-xs font-semibold text-azul-800 hover:text-oro-700 border border-gray-200 rounded-lg px-2 py-1"><i data-lucide="copy" class="size-3.5"></i> Copiar</button>
                        <button type="button" onclick="reiVer({{ $i }})" class="inline-flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-azul-800 border border-gray-200 rounded-lg px-2 py-1"><i data-lucide="chevron-down" class="size-3.5" id="reiIco{{ $i }}"></i> Detalle</button>
                    </div>
                </div>
                <pre id="reiDet{{ $i }}" class="hidden bg-gray-50 border-t border-gray-100 text-[11px] text-gray-600 p-4 overflow-x-auto whitespace-pre-wrap break-words">{{ $e['completo'] }}</pre>
            </div>
        @empty
            <div class="bg-white rounded-xl shadow p-10 text-center">
                <i data-lucide="check-circle-2" class="size-10 text-emerald-500 mx-auto mb-3"></i>
                <p class="text-gray-500">No hay errores registrados. ¡Todo funcionando bien!</p>
            </div>
        @endforelse
    </div>

    @if(!empty($errores))
    <script>
        var reiLogs = @json(array_column($errores, 'completo'));
        function reiCopiar(i){
            navigator.clipboard.writeText(reiLogs[i]).then(function(){
                Swal.fire({ icon:'success', title:'Copiado', timer:1000, showConfirmButton:false });
            });
        }
        function reiVer(i){
            var d = document.getElementById('reiDet'+i);
            var ico = document.getElementById('reiIco'+i);
            d.classList.toggle('hidden');
            if (ico) ico.style.transform = d.classList.contains('hidden') ? '' : 'rotate(180deg)';
        }
    </script>
    @endif
</x-app-layout>
