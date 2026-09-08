<!DOCTYPE html>
<html lang="es">
<head>
<script>
    // Aplica el modo oscuro ANTES de pintar, para que no parpadee en blanco.
    (function () {
        const g = localStorage.getItem('rei-tema');
        const oscuro = g ? g === 'oscuro' : window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (oscuro) document.documentElement.classList.add('dark');
    })();
</script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Sistema REI' }} · {{ $perfil->nombre ?? 'Reciclaje Envases Industriales' }}</title>
@php $favi = (!empty($perfil->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($perfil->logo)) ? asset('storage/'.$perfil->logo) : null; @endphp
@if($favi)<link rel="icon" href="{{ $favi }}">@endif

@php
    $reiHexRgb = function ($hex, $def) {
        $h = ltrim($hex ?: $def, '#');
        if (strlen($h) === 3) { $h = $h[0].$h[0].$h[1].$h[1].$h[2].$h[2]; }
        return hexdec(substr($h, 0, 2)) . ' ' . hexdec(substr($h, 2, 2)) . ' ' . hexdec(substr($h, 4, 2));
    };
    $azul800rgb = $reiHexRgb($perfil->color_primario ?? '#0B3C74', '#0B3C74');
    $oro500rgb  = $reiHexRgb($perfil->color_secundario ?? '#c9971f', '#c9971f');
@endphp
<style>:root{ --azul-800: {{ $azul800rgb }}; --oro-500: {{ $oro500rgb }}; }</style>
@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="min-h-screen bg-gray-100 text-gray-800 antialiased" data-ok="{{ session('ok') }}" data-error="{{ session('error') }}">
{{-- Barra de carga (no bloquea: es solo visual) --}}
<div id="reiLoad" style="position:fixed;top:0;left:0;height:3px;width:0;z-index:9999;background:linear-gradient(90deg,#0B3C74,#c9971f);transition:width .25s ease;box-shadow:0 0 8px rgba(201,151,31,.6)"></div>
@php
    $u = auth()->user();
    $todos = [
        ['label'=>'Panel',              'icon'=>'layout-dashboard', 'url'=>route('dashboard'),          'active'=>request()->routeIs('dashboard'),   'perm'=>null],
        ['label'=>'Boletas',            'icon'=>'file-text',        'url'=>route('boletas.index'),      'active'=>request()->routeIs('boletas.*'),    'perm'=>'boletas'],
        ['label'=>'Órdenes de Trabajo', 'icon'=>'clipboard-list',   'url'=>route('ordenes.index'),      'active'=>request()->routeIs('ordenes.*'),    'perm'=>'ordenes'],
        ['label'=>'Despachos',          'icon'=>'truck',            'url'=>route('despachos.index'),    'active'=>request()->routeIs('despachos.*'),  'perm'=>'despachos'],
        ['label'=>'Certificados',       'icon'=>'award',            'url'=>route('certificados.index'), 'active'=>request()->routeIs('certificados.*'),'perm'=>'certificados'],
        ['label'=>'Etiquetas',          'icon'=>'tag',              'url'=>route('etiquetas.index'),    'active'=>request()->routeIs('etiquetas.*'),  'perm'=>'etiquetas'],
        ['label'=>'Clientes',           'icon'=>'users',            'url'=>route('clientes.index'),     'active'=>request()->routeIs('clientes.*'),   'perm'=>'clientes'],
        ['label'=>'Proveedores',        'icon'=>'handshake',        'url'=>route('proveedores.index'),  'active'=>request()->routeIs('proveedores.*'),'perm'=>'proveedores'],
        ['label'=>'Personal',           'icon'=>'id-card',          'url'=>route('personal.index'),     'active'=>request()->routeIs('personal.*'),   'perm'=>'personal'],
        ['label'=>'Transporte',         'icon'=>'truck',            'url'=>route('transportes.index'),  'active'=>request()->routeIs('transportes.*'),'perm'=>'transporte'],
        ['label'=>'Solventes',          'icon'=>'fuel',             'url'=>route('solventes.index'),    'active'=>request()->routeIs('solventes.*'),  'perm'=>'solventes'],
        ['label'=>'Pintura',            'icon'=>'paint-bucket',     'url'=>route('pinturas.index'),     'active'=>request()->routeIs('pinturas.*'),   'perm'=>'pinturas'],
        ['label'=>'Insumos',            'icon'=>'package-2',        'url'=>route('insumos.index'),      'active'=>request()->routeIs('insumos.*'),    'perm'=>'insumos'],
        ['label'=>'Desechos',           'icon'=>'trash-2',          'url'=>route('desechos.index'),     'active'=>request()->routeIs('desechos.*'),   'perm'=>'desechos'],
        ['label'=>'Lavado pichingas',   'icon'=>'washing-machine',  'url'=>route('pichingas.index'),    'active'=>request()->routeIs('pichingas.*'),  'perm'=>'pichingas'],
        ['label'=>'Mensajes / SMS',     'icon'=>'send',             'url'=>route('mensajes.index'),     'active'=>request()->routeIs('mensajes.*'),   'perm'=>'mensajes'],
        ['label'=>'Reportes',           'icon'=>'bar-chart-3',      'url'=>route('reportes.index'),     'active'=>request()->routeIs('reportes.*'),   'perm'=>'reportes'],
        ['label'=>'Calculadora',        'icon'=>'calculator',       'url'=>route('calculadora'),        'active'=>request()->routeIs('calculadora'),  'perm'=>'calculadora'],
        ['label'=>'Auditoría',          'icon'=>'history',          'url'=>route('auditoria.index'),    'active'=>request()->routeIs('auditoria.*'),  'perm'=>'auditoria'],
        ['label'=>'Usuarios',           'icon'=>'user-cog',         'url'=>route('usuarios.index'),     'active'=>request()->routeIs('usuarios.*'),   'perm'=>'usuarios'],
        ['label'=>'Registro de errores','icon'=>'bug',              'url'=>route('logs.index'),         'active'=>request()->routeIs('logs.*'),       'perm'=>'logs'],
        ['label'=>'Perfil del negocio', 'icon'=>'building',         'url'=>route('perfil.edit'),        'active'=>request()->routeIs('perfil.*'),     'perm'=>'perfil'],
    ];
    $rei_menu = array_filter($todos, fn($i) => $i['perm'] === null || ($u && $u->puede($i['perm'])));
@endphp

<div class="flex min-h-screen">
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

    {{-- ===== MENÚ LATERAL ===== --}}
    <aside id="appSidebar" class="fixed lg:sticky inset-y-0 left-0 lg:top-0 z-40 -translate-x-full lg:translate-x-0 transition-transform duration-200 w-64 h-screen shrink-0 bg-azul-950 text-white flex flex-col">
        <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10">
            @if(!empty($perfil->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($perfil->logo))
                <img src="{{ asset('storage/'.$perfil->logo) }}" alt="logo" class="size-9 rounded-lg object-contain bg-white/10 p-0.5">
            @else
                <div class="size-9 rounded-lg bg-gradient-to-br from-azul-800 to-azul-400 flex items-center justify-center font-bold text-oro-300 text-sm">REI</div>
            @endif
            <div>
                <div class="font-bold text-sm leading-tight">{{ \Illuminate\Support\Str::limit($perfil->nombre ?? 'Reciclaje Envases', 22) }}</div>
                <div class="text-[11px] text-white/50">ID PYME {{ $perfil->id_pyme ?? '32442' }}</div>
            </div>
        </div>

        {{-- Buscador del menú --}}
        <div class="px-3 pt-3 pb-2 shrink-0">
            <div class="relative">
                <i data-lucide="search" class="absolute left-2.5 top-2.5 size-4 text-white/40"></i>
                <input type="text" id="reiBuscarMenu" placeholder="Buscar en el menú…" autocomplete="off"
                       class="w-full bg-white/10 border border-white/15 rounded-lg pl-8 pr-7 py-2 text-sm text-white placeholder-white/40 focus:outline-none focus:border-oro-300/60">
            </div>
        </div>

        <nav id="reiMenu" class="flex-1 overflow-y-auto overscroll-contain py-1 px-3 space-y-1">
            @foreach($rei_menu as $item)
                <a href="{{ $item['url'] }}"
                   data-menu-texto="{{ mb_strtolower($item['label']) }}"
                   class="rei-item-menu flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ $item['active'] ? 'bg-oro-500/20 text-oro-300' : 'text-white/75 hover:bg-white/5 hover:text-white' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="size-[18px] shrink-0"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
            <p id="reiMenuVacio" class="hidden text-center text-white/40 text-xs py-4">Nada coincide con esa búsqueda.</p>
        </nav>
    </aside>

    {{-- ===== COLUMNA DE CONTENIDO ===== --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-5 py-3 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden text-gray-500">
                    <i data-lucide="menu" class="size-5"></i>
                </button>
                <h1 class="text-lg font-semibold text-azul-950">{{ $title ?? 'Sistema REI' }}</h1>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <span class="text-gray-600 hidden sm:inline">{{ Auth::user()->name ?? '' }}</span>
                <a href="{{ route('password.form') }}" title="Cambiar contraseña" class="text-gray-500 hover:text-azul-800 border border-gray-200 rounded-lg p-2 transition-colors">
                    <i data-lucide="key-round" class="size-4"></i>
                </a>
                <button type="button" onclick="reiModoOscuro()" title="Modo oscuro" class="text-gray-500 hover:text-azul-800 border border-gray-200 rounded-lg p-2 transition-colors">
                    <i data-lucide="moon" id="reiIconoOscuro" class="size-4"></i>
                    <i data-lucide="sun" id="reiIconoClaro" class="size-4 hidden"></i>
                </button>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" title="Cerrar sesión" class="flex items-center gap-1.5 text-gray-500 hover:text-red-600 border border-gray-200 hover:border-red-300 rounded-lg px-2.5 py-1.5 transition-colors">
                        <i data-lucide="log-out" class="size-4"></i>
                        <span class="hidden sm:inline text-xs font-semibold">Salir</span>
                    </button>
                </form>
            </div>
        </header>

        {{-- Encabezado propio de cada página (slot header de las vistas) --}}
        @isset($header)
            <div class="bg-white border-b border-gray-200 px-5 py-4">
                {{ $header }}
            </div>
        @endisset

        <main class="flex-1 p-5">
            {{ $slot }}
        </main>

        <footer class="text-center text-xs text-gray-400 py-4">
            &copy; {{ date('Y') }} Jeffry Zeas
        </footer>
    </div>
</div>

@stack('scripts')
</body>
</html>
