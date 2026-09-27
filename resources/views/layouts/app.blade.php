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
<title>{{ $title ?? 'Sistema REI' }} · {{ $perfil->nombre ?? 'Reciclaje de Envases Industriales' }}</title>
@php $favi = (!empty($perfil->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($perfil->logo)) ? asset('storage/'.$perfil->logo) : null; @endphp
@if($favi)<link rel="icon" href="{{ $favi }}">@endif

@php
    $reiHexRgb = static function ($hex, $fallback) {
        $hex = ltrim((string)($hex ?: $fallback), '#');
        if (!preg_match('/^[0-9a-fA-F]{6}$/', $hex)) $hex = ltrim($fallback, '#');
        return hexdec(substr($hex,0,2)).' '.hexdec(substr($hex,2,2)).' '.hexdec(substr($hex,4,2));
    };
    $reiPrimaryRgb = $reiHexRgb($perfil->color_primario ?? null, '#0B3C74');
    $reiSecondaryRgb = $reiHexRgb($perfil->color_secundario ?? null, '#c9971f');
@endphp
<style>:root{--rei-primary-rgb:{{ $reiPrimaryRgb }};--rei-secondary-rgb:{{ $reiSecondaryRgb }};}</style>
@vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
/* ===== MODO OSCURO (overrides sobre las clases que ya usan las vistas) ===== */
.dark body { background-color:#0f1520; color:#d1d9e6; }
.dark main { background-color:#0f1520; }
.dark header.bg-white { background-color:#16202e !important; border-color:#263243 !important; }
.dark .bg-white { background-color:#182233 !important; }
.dark .bg-gray-50, .dark .bg-gray-100, .dark .bg-slate-100 { background-color:#1c2838 !important; }
.dark .bg-blue-50 { background-color:#142338 !important; }
.dark .bg-green-50, .dark .bg-emerald-50 { background-color:#0f2a20 !important; }
.dark .bg-red-50 { background-color:#2a1414 !important; }
.dark .text-azul-950, .dark .text-blue-900 { color:#eef3fb !important; }
.dark .text-azul-800, .dark .text-blue-800 { color:#7fb0e8 !important; }
.dark .text-gray-900,.dark .text-gray-800 { color:#e5ebf3 !important; }
.dark .text-gray-700 { color:#c3cbd8 !important; }
.dark .text-gray-600 { color:#aab6c7 !important; }
.dark .text-gray-500 { color:#8b96a8 !important; }
.dark .border-gray-200,.dark .border-gray-300,.dark .border-slate-200 { border-color:#2a3648 !important; }
.dark .divide-y > * + * { border-color:#2a3648 !important; }
.dark input,.dark select,.dark textarea { background-color:#101826 !important; color:#e5ebf3 !important; border-color:#2a3648 !important; }
.dark input::placeholder,.dark textarea::placeholder { color:#5c6779; }

/* Alto real del menú en celular (evita que el 100vh quede tapado) */
#appSidebar { height:100vh; }
@supports (height:100dvh){ #appSidebar{ height:100dvh; } }
@media (min-width:1024px){ #appSidebar{ height:100vh; } }
#reiMenu { padding-bottom:28px; -webkit-overflow-scrolling:touch; }

/* ===== Campo lleno = borde verde (feedback visual) ===== */
.rei-lleno { border-color:#16a34a !important; background-color:#f0fdf4 !important; }
.dark .rei-lleno { background-color:#0f2a20 !important; border-color:#22c55e !important; }
</style>
</head>
<body class="min-h-screen bg-gray-100 text-gray-800 antialiased">
{{-- Barra de carga (no bloquea: es solo visual) --}}
<div id="reiLoad" style="position:fixed;top:0;left:0;height:3px;width:0;z-index:9999;background:linear-gradient(90deg,#0B3C74,#c9971f);transition:width .25s ease;box-shadow:0 0 8px rgba(201,151,31,.6)"></div>
<script>
    (function(){
        var bar = document.getElementById('reiLoad');
        var timer;
        function start(){
            if (!bar) return;
            bar.style.width = '0';
            var p = 8;
            bar.style.width = p + '%';
            clearInterval(timer);
            timer = setInterval(function(){
                p += Math.max(0.5, (90 - p) * 0.08);
                if (p >= 90) { p = 90; clearInterval(timer); }
                bar.style.width = p + '%';
            }, 200);
        }
        // Al enviar un formulario o navegar por un enlace interno, arranca la barra.
        document.addEventListener('submit', function(e){
            if (e.target && e.target.method && e.target.method.toLowerCase() !== 'get' && !e.target.getAttribute('data-confirm')) start();
        }, true);
        document.addEventListener('click', function(e){
            var a = e.target.closest ? e.target.closest('a') : null;
            if (a && a.href && a.target !== '_blank' && !a.href.includes('#') && a.origin === location.origin) start();
        }, true);
        window.addEventListener('pageshow', function(){ if (bar){ clearInterval(timer); bar.style.width = '100%'; setTimeout(function(){ bar.style.width='0'; }, 300); } });
    })();
</script>
@php
    $u = auth()->user();
    $todos = [
        ['label'=>'Panel',              'icon'=>'layout-dashboard', 'url'=>route('dashboard'),          'active'=>request()->routeIs('dashboard'),   'perm'=>null],
        ['label'=>'Boletas',            'icon'=>'file-text',        'url'=>route('boletas.index'),      'active'=>request()->routeIs('boletas.*'),    'perm'=>'boletas'],
        ['label'=>'Informe Estañones',   'icon'=>'file-spreadsheet', 'url'=>route('informes-estanones.index'), 'active'=>request()->routeIs('informes-estanones.*'), 'perm'=>'informes_estanones'],
        ['label'=>'Órdenes de Trabajo', 'icon'=>'clipboard-list',   'url'=>route('ordenes.index'),      'active'=>request()->routeIs('ordenes.*'),    'perm'=>'ordenes'],
        ['label'=>'Despachos',          'icon'=>'truck',            'url'=>route('despachos.index'),    'active'=>request()->routeIs('despachos.*'),  'perm'=>'despachos'],
        ['label'=>'Certificados',       'icon'=>'award',            'url'=>route('certificados.index'), 'active'=>request()->routeIs('certificados.*'),'perm'=>'certificados'],
        ['label'=>'Etiquetas',          'icon'=>'tag',              'url'=>route('etiquetas.index'),    'active'=>request()->routeIs('etiquetas.*'),  'perm'=>'etiquetas'],
        ['label'=>'Clientes',           'icon'=>'users',            'url'=>route('clientes.index'),     'active'=>request()->routeIs('clientes.*'),   'perm'=>'clientes'],
        ['label'=>'Proveedores',        'icon'=>'handshake',        'url'=>route('proveedores.index'),  'active'=>request()->routeIs('proveedores.*'),'perm'=>'proveedores'],
        ['label'=>'Personal',           'icon'=>'id-card',          'url'=>route('personal.index'),     'active'=>request()->routeIs('personal.*'),   'perm'=>'personal'],
        ['label'=>'Config. Firmas',     'icon'=>'pen-tool',         'url'=>route('firmas.index'),       'active'=>request()->routeIs('firmas.*'),     'perm'=>'personal'],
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

<script>


    // ===== PDF individual de Orden de Trabajo: diseño HTML exacto en 2 páginas =====
    (function(){
        let iframeOrdenPdf = null;
        let timerOrdenPdf = null;

        function limpiarOrdenPdf(){
            clearTimeout(timerOrdenPdf);
            timerOrdenPdf = null;
            if (iframeOrdenPdf) { iframeOrdenPdf.remove(); iframeOrdenPdf = null; }
        }

        document.addEventListener('click', function(e){
            const enlace = e.target.closest ? e.target.closest('[data-orden-pdf]') : null;
            if (!enlace) return;
            e.preventDefault();

            limpiarOrdenPdf();
            Swal.fire({
                title:'Generando PDF…', text:'Preparando las 2 páginas de la Orden de Trabajo',
                allowOutsideClick:false, allowEscapeKey:false, showConfirmButton:false,
                didOpen:() => Swal.showLoading()
            });

            iframeOrdenPdf = document.createElement('iframe');
            iframeOrdenPdf.src = enlace.href;
            iframeOrdenPdf.setAttribute('aria-hidden','true');
            iframeOrdenPdf.style.position='fixed';
            iframeOrdenPdf.style.width='1px';
            iframeOrdenPdf.style.height='1px';
            iframeOrdenPdf.style.opacity='0';
            iframeOrdenPdf.style.pointerEvents='none';
            iframeOrdenPdf.style.border='0';
            iframeOrdenPdf.style.left='-9999px';
            document.body.appendChild(iframeOrdenPdf);

            timerOrdenPdf = setTimeout(function(){
                limpiarOrdenPdf();
                Swal.fire({icon:'warning', title:'No se pudo generar', text:'La generación del PDF tardó demasiado. Inténtalo nuevamente.', confirmButtonColor:'#0B3C74'});
            }, 60000);
        }, true);

        window.addEventListener('message', function(e){
            if (e.origin !== window.location.origin || !e.data || !e.data.type) return;
            if (e.data.type === 'rei-orden-pdf-ok') {
                limpiarOrdenPdf();
                Swal.close();
            }
            if (e.data.type === 'rei-orden-pdf-error') {
                const mensaje = e.data.message || 'No se pudo generar el PDF.';
                limpiarOrdenPdf();
                Swal.fire({icon:'warning', title:'No se pudo generar', text:mensaje, confirmButtonColor:'#0B3C74'});
            }
        });
    })();

    document.addEventListener('DOMContentLoaded', function(){
        if (window.lucide) window.lucide.createIcons();
    });

    function toggleSidebar() {
        const menu  = document.getElementById('appSidebar');
        const fondo = document.getElementById('sidebarOverlay');
        const abierto = menu.classList.toggle('-translate-x-full') === false;
        fondo.classList.toggle('hidden', !abierto);
        document.body.style.overflow = abierto ? 'hidden' : '';
    }

    // Buscador del menú
    (function () {
        const b = document.getElementById('reiBuscarMenu');
        const vacio = document.getElementById('reiMenuVacio');
        if (!b) return;
        const norm = t => (t||'').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
        b.addEventListener('input', function () {
            const q = norm(b.value.trim());
            let vis = 0;
            document.querySelectorAll('.rei-item-menu').forEach(function (a) {
                const ok = q === '' || norm(a.dataset.menuTexto).includes(q);
                a.classList.toggle('hidden', !ok);
                if (ok) vis++;
            });
            if (vacio) vacio.classList.toggle('hidden', vis > 0);
        });
    })();

    // Modo oscuro
    function reiIconoModo() {
        const oscuro = document.documentElement.classList.contains('dark');
        document.getElementById('reiIconoOscuro')?.classList.toggle('hidden', oscuro);
        document.getElementById('reiIconoClaro')?.classList.toggle('hidden', !oscuro);
    }
    function reiModoOscuro() {
        const oscuro = document.documentElement.classList.toggle('dark');
        localStorage.setItem('rei-tema', oscuro ? 'oscuro' : 'claro');
        reiIconoModo();
    }
    reiIconoModo();

    // ===== Confirmaciones bonitas (SweetAlert) en vez del confirm() del navegador =====
    document.addEventListener('submit', function(e){
        var form = e.target;
        if (!form || !form.getAttribute) return;
        var msg = form.getAttribute('data-confirm');
        if (!msg) return;
        e.preventDefault();
        e.stopPropagation();
        Swal.fire({
            title: '¿Confirmar?',
            text: msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#0B3C74',
            cancelButtonColor: '#9ca3af',
            reverseButtons: true
        }).then(function(r){ if (r.isConfirmed) { form.submit(); } });
    }, true);

    // ===== Marca en verde los campos que tienen datos =====
    function reiMarcarLlenos(scope){
        (scope || document).querySelectorAll('input, select, textarea').forEach(function(el){
            if (['checkbox','radio','file','hidden','submit','button'].includes(el.type)) return;
            var pintar = function(){
                var v = (el.value || '').toString().trim();
                el.classList.toggle('rei-lleno', v !== '');
            };
            pintar();
            el.addEventListener('input', pintar);
            el.addEventListener('change', pintar);
        });
    }
    document.addEventListener('DOMContentLoaded', function(){ reiMarcarLlenos(document); });

    // ===== PDF individual de Boletas: descarga sin cambiar de página =====
    (function(){
        let iframePdf = null;
        let temporizadorPdf = null;

        function limpiarGeneradorPdf(){
            clearTimeout(temporizadorPdf);
            temporizadorPdf = null;
            if (iframePdf) {
                iframePdf.remove();
                iframePdf = null;
            }
        }

        document.addEventListener('click', function(e){
            const enlace = e.target.closest ? e.target.closest('[data-boleta-pdf]') : null;
            if (!enlace) return;
            e.preventDefault();

            limpiarGeneradorPdf();
            Swal.fire({
                title: 'Generando PDF…',
                text: 'Un momento por favor',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });

            iframePdf = document.createElement('iframe');
            iframePdf.src = enlace.href;
            iframePdf.setAttribute('aria-hidden', 'true');
            iframePdf.style.position = 'fixed';
            iframePdf.style.width = '1px';
            iframePdf.style.height = '1px';
            iframePdf.style.opacity = '0';
            iframePdf.style.pointerEvents = 'none';
            iframePdf.style.border = '0';
            iframePdf.style.left = '-9999px';
            document.body.appendChild(iframePdf);

            temporizadorPdf = setTimeout(function(){
                limpiarGeneradorPdf();
                Swal.fire({ icon:'warning', title:'No se pudo generar', text:'La generación del PDF tardó demasiado. Inténtalo nuevamente.', confirmButtonColor:'#0B3C74' });
            }, 45000);
        }, true);

        window.addEventListener('message', function(e){
            if (e.origin !== window.location.origin || !e.data || !e.data.type) return;
            if (e.data.type === 'rei-boleta-pdf-ok') {
                limpiarGeneradorPdf();
                Swal.close();
            }
            if (e.data.type === 'rei-boleta-pdf-error') {
                const mensaje = e.data.message || 'No se pudo generar el PDF.';
                limpiarGeneradorPdf();
                Swal.fire({ icon:'warning', title:'No se pudo generar', text:mensaje, confirmButtonColor:'#0B3C74' });
            }
        });
    })();


    // ===== PDF individual de Despacho: diseño HTML exacto y descarga sin cambiar de página =====
    (function(){
        let iframeDespachoPdf = null;
        let timerDespachoPdf = null;

        function limpiarDespachoPdf(){
            clearTimeout(timerDespachoPdf);
            timerDespachoPdf = null;
            if (iframeDespachoPdf) {
                iframeDespachoPdf.remove();
                iframeDespachoPdf = null;
            }
        }

        document.addEventListener('click', function(e){
            const enlace = e.target.closest ? e.target.closest('[data-despacho-pdf]') : null;
            if (!enlace) return;
            e.preventDefault();

            limpiarDespachoPdf();
            Swal.fire({
                title:'Generando PDF…',
                text:'Preparando el diseño del despacho',
                allowOutsideClick:false,
                allowEscapeKey:false,
                showConfirmButton:false,
                didOpen:() => Swal.showLoading()
            });

            iframeDespachoPdf = document.createElement('iframe');
            iframeDespachoPdf.src = enlace.href;
            iframeDespachoPdf.setAttribute('aria-hidden','true');
            iframeDespachoPdf.style.position='fixed';
            iframeDespachoPdf.style.width='1px';
            iframeDespachoPdf.style.height='1px';
            iframeDespachoPdf.style.opacity='0';
            iframeDespachoPdf.style.pointerEvents='none';
            iframeDespachoPdf.style.border='0';
            iframeDespachoPdf.style.left='-9999px';
            document.body.appendChild(iframeDespachoPdf);

            timerDespachoPdf = setTimeout(function(){
                limpiarDespachoPdf();
                Swal.fire({icon:'warning', title:'No se pudo generar', text:'La generación del PDF tardó demasiado. Inténtalo nuevamente.', confirmButtonColor:'#0B3C74'});
            }, 45000);
        }, true);

        window.addEventListener('message', function(e){
            if (e.origin !== window.location.origin || !e.data || !e.data.type) return;
            if (e.data.type === 'rei-despacho-pdf-ok') {
                limpiarDespachoPdf();
                Swal.close();
            }
            if (e.data.type === 'rei-despacho-pdf-error') {
                const mensaje = e.data.message || 'No se pudo generar el PDF.';
                limpiarDespachoPdf();
                Swal.fire({icon:'warning', title:'No se pudo generar', text:mensaje, confirmButtonColor:'#0B3C74'});
            }
        });
    })();


    // ===== PDF individual de Certificado: diseño HTML exacto y descarga sin cambiar de página =====
    (function(){
        let iframeCertPdf = null;
        let timerCertPdf = null;

        function limpiarCertPdf(){
            clearTimeout(timerCertPdf);
            timerCertPdf = null;
            if (iframeCertPdf) { iframeCertPdf.remove(); iframeCertPdf = null; }
        }

        document.addEventListener('click', function(e){
            const enlace = e.target.closest ? e.target.closest('[data-certificado-pdf]') : null;
            if (!enlace) return;
            e.preventDefault();

            limpiarCertPdf();
            Swal.fire({
                title:'Generando PDF…', text:'Preparando el diseño del certificado',
                allowOutsideClick:false, allowEscapeKey:false, showConfirmButton:false,
                didOpen:() => Swal.showLoading()
            });

            iframeCertPdf = document.createElement('iframe');
            iframeCertPdf.src = enlace.href;
            iframeCertPdf.setAttribute('aria-hidden','true');
            iframeCertPdf.style.position='fixed';
            iframeCertPdf.style.width='1px';
            iframeCertPdf.style.height='1px';
            iframeCertPdf.style.opacity='0';
            iframeCertPdf.style.pointerEvents='none';
            iframeCertPdf.style.border='0';
            iframeCertPdf.style.left='-9999px';
            document.body.appendChild(iframeCertPdf);

            timerCertPdf = setTimeout(function(){
                limpiarCertPdf();
                Swal.fire({icon:'warning', title:'No se pudo generar', text:'La generación del PDF tardó demasiado. Inténtalo nuevamente.', confirmButtonColor:'#0B3C74'});
            }, 45000);
        }, true);

        window.addEventListener('message', function(e){
            if (e.origin !== window.location.origin || !e.data || !e.data.type) return;
            if (e.data.type === 'rei-certificado-pdf-ok') {
                limpiarCertPdf();
                Swal.close();
            }
            if (e.data.type === 'rei-certificado-pdf-error') {
                const mensaje = e.data.message || 'No se pudo generar el PDF.';
                limpiarCertPdf();
                Swal.fire({icon:'warning', title:'No se pudo generar', text:mensaje, confirmButtonColor:'#0B3C74'});
            }
        });
    })();



    document.addEventListener('DOMContentLoaded', function(){
        @if(session('ok'))
            Swal.fire({ icon:'success', title:'Listo', text:@json(session('ok')), confirmButtonColor:'#0B3C74' });
        @endif
        @if(session('error'))
            Swal.fire({ icon:'warning', title:'Atención', text:@json(session('error')), confirmButtonColor:'#0B3C74' });
        @endif
        @if($errors->any())
            Swal.fire({ icon:'warning', title:'Revisá los datos', text:@json($errors->first()), confirmButtonColor:'#0B3C74' });
        @endif
    });
</script>
@stack('scripts')
</body>
</html>
