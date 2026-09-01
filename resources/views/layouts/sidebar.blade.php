<aside x-cloak
    class="fixed inset-y-0 left-0 z-30 w-64 bg-blue-900 flex flex-col transform transition-transform duration-200 ease-in-out lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

    {{-- Logo --}}
    <div class="flex items-center gap-3 h-16 px-5 border-b border-blue-800">
        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-[#c9a227] text-blue-900 font-black text-lg shadow">R</div>
        <div class="leading-tight">
            <div class="text-white font-bold">REI</div>
            <div class="text-[10px] uppercase tracking-widest text-[#e0b93d]">Trazabilidad</div>
        </div>
    </div>

    {{-- Navegación --}}
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        @php
            $items = [
                ['route' => 'dashboard',          'match' => 'dashboard',      'label' => 'Panel',        'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75'],
                ['route' => 'boletas.index',      'match' => 'boletas.*',      'label' => 'Boletas',      'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                ['route' => 'ordenes.index',      'match' => 'ordenes.*',      'label' => 'Órdenes',      'icon' => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z'],
                ['route' => 'despachos.index',    'match' => 'despachos.*',    'label' => 'Despachos',    'icon' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
                ['route' => 'certificados.index', 'match' => 'certificados.*', 'label' => 'Certificados', 'icon' => 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z'],
                ['route' => 'etiquetas.index',    'match' => 'etiquetas.*',    'label' => 'Etiquetas',    'icon' => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z'],
            ];
        @endphp

        @foreach ($items as $it)
            @php $active = request()->routeIs($it['match']); @endphp
            <a href="{{ route($it['route']) }}" @click="sidebarOpen = false"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ $active
                    ? 'bg-blue-800 text-white border-l-4 border-[#e0b93d] pl-2'
                    : 'text-blue-100 hover:bg-blue-800/60 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ $active ? 'text-[#e0b93d]' : 'text-blue-300' }}"
                     fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $it['icon'] }}"/>
                </svg>
                {{ $it['label'] }}
            </a>
        @endforeach
    </nav>

    {{-- Pie del sidebar --}}
    <div class="px-5 py-4 border-t border-blue-800">
        <p class="text-[11px] text-blue-300">Reciclaje Envases Industriales</p>
        <p class="text-[11px] text-[#e0b93d]">ID PYME 32442 · Cartago</p>
    </div>
</aside>
