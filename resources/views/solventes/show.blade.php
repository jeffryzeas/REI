<x-app-layout title="Solvente">
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <i data-lucide="fuel" class="size-5 text-azul-800"></i>
                <h2 class="text-xl font-bold text-azul-950">{{ $solvente->nombre }}</h2>
                @if($solvente->codigo)<span class="font-mono text-xs text-gray-400">· {{ $solvente->codigo }}</span>@endif
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $solvente->estado === 'finalizado' ? 'bg-gray-200 text-gray-600' : 'bg-emerald-100 text-emerald-700' }}">{{ strtoupper($solvente->estado) }}</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('solventes.edit', $solvente) }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="pencil" class="size-4"></i> Editar</a>
                <form action="{{ route('solventes.finalizar', $solvente) }}" method="POST">@csrf<button class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="flag" class="size-4"></i> {{ $solvente->estado === 'finalizado' ? 'Reabrir' : 'Finalizar' }}</button></form>
                <a href="{{ route('solventes.index') }}" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm px-3 py-2 rounded-lg"><i data-lucide="arrow-left" class="size-4"></i> Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto" x-data="{ tab: 'resumen', usoVario: false }">
        {{-- Pestañas --}}
        <div class="flex flex-wrap gap-1 bg-white rounded-xl shadow p-1 mb-6">
            <button @click="tab='resumen'" :class="tab==='resumen' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="gauge" class="size-4"></i> Resumen</button>
            <button @click="tab='registrar'" :class="tab==='registrar' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="minus-circle" class="size-4"></i> Registrar retiro</button>
            <button @click="tab='historial'" :class="tab==='historial' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="history" class="size-4"></i> Historial</button>
            <button @click="tab='mensaje'" :class="tab==='mensaje' ? 'bg-azul-800 text-white' : 'text-gray-600 hover:bg-gray-50'" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold"><i data-lucide="message-circle" class="size-4"></i> Mensaje</button>
        </div>

        {{-- RESUMEN --}}
        <div x-show="tab==='resumen'" x-cloak class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Total</div><div class="text-xl font-bold text-azul-950">{{ rtrim(rtrim(number_format($solvente->galones_total,2),'0'),'.') }} gal</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Consumido</div><div class="text-xl font-bold text-amber-600">{{ rtrim(rtrim(number_format($solvente->consumido(),2),'0'),'.') }} gal</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Disponible</div><div class="text-xl font-bold {{ $solvente->disponible() <= 5 ? 'text-red-600' : 'text-emerald-600' }}">{{ rtrim(rtrim(number_format($solvente->disponible(),2),'0'),'.') }} gal</div></div>
            <div class="bg-white rounded-xl shadow p-4"><div class="text-xs text-gray-500">Estañones lavados</div><div class="text-xl font-bold text-azul-950">{{ $solvente->estanonesLavados() }}</div></div>
        </div>

        {{-- REGISTRAR --}}
        <div x-show="tab==='registrar'" x-cloak class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-4"><i data-lucide="minus-circle" class="size-4"></i> Registrar retiro del día</h3>
            <form action="{{ route('solventes.consumo', $solvente) }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid md:grid-cols-4 gap-3 items-end">
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Fecha</label><input type="date" name="fecha" value="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Persona</label>
                        <select name="persona" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600">
                            <option value="">— Elegí —</option>
                            @foreach ($personal as $per)<option value="{{ $per->nombre }}">{{ $per->nombre }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Galones</label><input type="number" step="0.01" name="galones" required placeholder="0" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                    <label class="inline-flex items-center gap-2 pb-2"><input type="checkbox" name="uso_vario" value="1" x-model="usoVario" class="rounded text-azul-600 focus:ring-azul-600"><span class="text-sm text-gray-700">Uso vario</span></label>
                </div>
                @if($solvente->proposito === 'lavar')
                <div class="grid md:grid-cols-3 gap-3 items-end" x-show="!usoVario">
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Estañones lavados</label><input type="number" name="estanones_lavados" placeholder="0" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Revisados (buenos)</label><input type="number" name="revisados" placeholder="0" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                    <div><label class="block text-xs font-medium text-gray-500 mb-1">Pendientes de lavar</label><input type="number" name="pendientes" placeholder="0" class="w-full rounded-lg border-gray-300 text-sm focus:border-azul-600 focus:ring-azul-600"></div>
                </div>
                @endif
                <div class="flex justify-end">
                    <button class="inline-flex items-center justify-center gap-2 bg-azul-800 hover:bg-oro-500 text-white text-sm font-semibold px-4 py-2 rounded-lg"><i data-lucide="plus" class="size-4"></i> Agregar retiro</button>
                </div>
            </form>
        </div>

        {{-- HISTORIAL --}}
        <div x-show="tab==='historial'" x-cloak class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-3"><i data-lucide="history" class="size-4"></i> Historial de retiros</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-500 border-b"><th class="py-2 pr-3">Fecha</th><th class="py-2 pr-3">Persona</th><th class="py-2 pr-3 text-center">Galones</th>@if($solvente->proposito === 'lavar')<th class="py-2 pr-3 text-center">Lavados</th>@endif<th class="py-2"></th></tr></thead>
                    <tbody>
                    @forelse ($solvente->consumos as $c)
                        <tr class="border-b last:border-0">
                            <td class="py-2 pr-3">{{ optional($c->fecha)->format('d/m/Y') }}</td>
                            <td class="py-2 pr-3">{{ $c->persona ?? '—' }} @if($c->uso_vario)<span class="text-[10px] bg-amber-50 text-amber-700 px-1.5 py-0.5 rounded-full">uso vario</span>@endif</td>
                            <td class="py-2 pr-3 text-center font-semibold">{{ rtrim(rtrim(number_format($c->galones,2),'0'),'.') }}</td>
                            @if($solvente->proposito === 'lavar')<td class="py-2 pr-3 text-center">{{ $c->estanones_lavados ?? '—' }}</td>@endif
                            <td class="py-2 text-right">@if(auth()->user()->esAdmin())<form action="{{ route('solventes.consumo.borrar', [$solvente, $c]) }}" method="POST" data-confirm="¿Eliminar retiro?">@csrf @method('DELETE')<button class="text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="size-3.5"></i></button></form>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-gray-400">Aún no hay retiros.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- MENSAJE --}}
        <div x-show="tab==='mensaje'" x-cloak class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between mb-3">
                <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800"><i data-lucide="message-circle" class="size-4"></i> Mensaje para WhatsApp</h3>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="reiCopiarSms()" class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="copy" class="size-4"></i> Copiar</button>
                    <a id="reiWa" href="#" target="_blank" class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold px-3 py-2 rounded-lg"><i data-lucide="send" class="size-4"></i> Enviar por WhatsApp</a>
                </div>
            </div>
            <pre id="reiSms" class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-sm text-gray-700 whitespace-pre-wrap break-words">{{ $solvente->textoSms() }}</pre>
        </div>
    </div>

    <script>
        var reiSmsTexto = @json($solvente->textoSms());
        document.getElementById('reiWa').href = 'https://wa.me/?text=' + encodeURIComponent(reiSmsTexto);
        function reiCopiarSms(){ navigator.clipboard.writeText(reiSmsTexto).then(function(){ Swal.fire({ icon:'success', title:'Copiado', timer:1000, showConfirmButton:false }); }); }
    </script>
</x-app-layout>
