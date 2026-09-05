<x-app-layout title="Calculadora">
    <x-slot name="header">
        <div class="flex items-center gap-2"><i data-lucide="calculator" class="size-5 text-azul-800"></i><h2 class="text-xl font-bold text-azul-950">Calculadora de pintura</h2></div>
        <p class="text-gray-500 text-sm mt-1">Solo calcula, no guarda nada. Sirve para sacar el gasto y pasar los datos al registro diario.</p>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        {{-- PINTURA --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold uppercase text-azul-800 mb-4"><i data-lucide="paint-bucket" class="size-4"></i> Pintura (por lote)</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Estañones pintados con 1 cubeta</label><input id="pPintados" type="number" step="0.01" value="88" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Tamaño del lote (estañones)</label><input id="pLote" type="number" step="1" value="100" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Galones de pintura por cubeta</label><input id="pGalPint" type="number" step="0.01" value="5" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Galones de thinner por cubeta</label><input id="pGalThin" type="number" step="0.01" value="2" class="w-full rounded-lg border-gray-300 focus:border-azul-600 focus:ring-azul-600"></div>
            </div>
            <div class="grid grid-cols-3 gap-3 mt-5">
                <div class="bg-azul-50 rounded-lg p-4 text-center"><div class="text-[11px] uppercase text-azul-800 font-bold">Cubetas de pintura</div><div id="rCubetas" class="text-2xl font-bold text-azul-950">—</div></div>
                <div class="bg-oro-500/10 rounded-lg p-4 text-center"><div class="text-[11px] uppercase text-oro-700 font-bold">Galones de pintura</div><div id="rPintura" class="text-2xl font-bold text-azul-950">—</div></div>
                <div class="bg-emerald-50 rounded-lg p-4 text-center"><div class="text-[11px] uppercase text-emerald-700 font-bold">Galones de thinner</div><div id="rThinner" class="text-2xl font-bold text-azul-950">—</div></div>
            </div>
            <p class="text-xs text-gray-400 mt-3">Ejemplo: si con 1 cubeta pintaste 88 de un lote de 100 → hacen falta 1.14 cubetas, 5.68 gal de pintura y 2.27 gal de thinner para el lote completo.</p>
        </div>
    </div>

    <script>
        function num(id){ return parseFloat(document.getElementById(id).value) || 0; }
        function fmt(n){ return (Math.round(n*100)/100).toString(); }
        function calcPintura(){
            var pintados = num('pPintados'), lote = num('pLote'), galP = num('pGalPint'), galT = num('pGalThin');
            var cubetas = pintados > 0 ? lote / pintados : 0;
            document.getElementById('rCubetas').textContent = fmt(cubetas);
            document.getElementById('rPintura').textContent = fmt(cubetas * galP) + ' gal';
            document.getElementById('rThinner').textContent = fmt(cubetas * galT) + ' gal';
        }
        ['pPintados','pLote','pGalPint','pGalThin'].forEach(function(id){ document.getElementById(id).addEventListener('input', calcPintura); });
        calcPintura();
    </script>
</x-app-layout>
