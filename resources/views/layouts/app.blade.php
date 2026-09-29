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

/* ===== Alerta profesional de generación de PDF ===== */
.swal2-popup.rei-pdf-popup{
    width:min(410px,calc(100vw - 28px)) !important;
    padding:0 !important;
    border-radius:22px !important;
    overflow:hidden !important;
    background:#ffffff !important;
    box-shadow:0 24px 70px rgba(15,42,68,.22) !important;
    border:1px solid rgba(15,42,68,.08) !important;
}
.rei-pdf-work{padding:28px 28px 24px;text-align:center;color:#000}
.rei-pdf-brandline{height:5px;display:grid;grid-template-columns:1.35fr .9fr .7fr;margin:-28px -28px 24px}
.rei-pdf-brandline span:nth-child(1){background:#1B6B34}.rei-pdf-brandline span:nth-child(2){background:#0F2A44}.rei-pdf-brandline span:nth-child(3){background:#c9971f}
.rei-pdf-docwrap{width:76px;height:76px;margin:0 auto 16px;position:relative;display:grid;place-items:center;border-radius:22px;background:linear-gradient(145deg,#eef8f1,#eef4fb);box-shadow:inset 0 0 0 1px rgba(27,107,52,.09)}
.rei-pdf-doc{position:relative;width:38px;height:49px;border:3px solid #0F2A44;border-radius:7px;background:#fff;overflow:hidden;box-shadow:0 6px 15px rgba(15,42,68,.10)}
.rei-pdf-doc:before{content:'';position:absolute;left:7px;right:7px;top:13px;height:3px;border-radius:3px;background:#1B6B34;box-shadow:0 8px 0 #0F2A44,0 16px 0 #0F2A44;opacity:.9}
.rei-pdf-scan{position:absolute;left:3px;right:3px;height:4px;border-radius:10px;background:linear-gradient(90deg,transparent,#22c55e,transparent);filter:drop-shadow(0 0 5px rgba(34,197,94,.55));animation:reiPdfScan 1.25s ease-in-out infinite}
.rei-pdf-pulse{position:absolute;width:16px;height:16px;right:4px;bottom:5px;border-radius:50%;background:#16a34a;border:3px solid #fff;box-shadow:0 0 0 0 rgba(22,163,74,.35);animation:reiPdfPulse 1.4s ease-out infinite}
.rei-pdf-title{font-size:21px;line-height:1.2;font-weight:800;letter-spacing:-.02em;color:#000;margin:0}
.rei-pdf-subtitle{font-size:13px;line-height:1.45;color:#4b5563;margin:7px auto 18px;max-width:320px}
.rei-pdf-progress{height:8px;border-radius:999px;background:#e8edf3;overflow:hidden;position:relative}
.rei-pdf-progress:before{content:'';position:absolute;top:0;bottom:0;width:42%;border-radius:999px;background:linear-gradient(90deg,#1B6B34,#0F2A44);animation:reiPdfProgress 1.25s ease-in-out infinite}
.rei-pdf-status{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:13px;min-height:20px;font-size:12px;font-weight:700;color:#111827}
.rei-pdf-status-dot{width:8px;height:8px;border-radius:50%;background:#16a34a;box-shadow:0 0 0 5px rgba(22,163,74,.10);animation:reiPdfDot 1s ease-in-out infinite}.rei-pdf-status span:last-child{transition:opacity .12s ease}
.rei-pdf-hint{font-size:10.5px;color:#8b95a5;margin-top:10px}
.dark .swal2-popup.rei-pdf-popup{background:#172231 !important;border-color:#2a3648 !important}.dark .rei-pdf-work,.dark .rei-pdf-title,.dark .rei-pdf-status{color:#f4f7fb}.dark .rei-pdf-subtitle{color:#b5c0cf}.dark .rei-pdf-progress{background:#2a3648}.dark .rei-pdf-docwrap{background:linear-gradient(145deg,#13251a,#17283d)}.dark .rei-pdf-hint{color:#8390a2}
@keyframes reiPdfScan{0%{top:7px;opacity:.2}45%{opacity:1}100%{top:38px;opacity:.2}}
@keyframes reiPdfPulse{0%{box-shadow:0 0 0 0 rgba(22,163,74,.35)}70%{box-shadow:0 0 0 10px rgba(22,163,74,0)}100%{box-shadow:0 0 0 0 rgba(22,163,74,0)}}
@keyframes reiPdfProgress{0%{left:-42%}55%{left:42%}100%{left:105%}}
@keyframes reiPdfDot{0%,100%{transform:scale(.85);opacity:.65}50%{transform:scale(1.15);opacity:1}}
@media (prefers-reduced-motion:reduce){.rei-pdf-scan,.rei-pdf-pulse,.rei-pdf-progress:before,.rei-pdf-status-dot{animation-duration:2.4s}}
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
        ['label'=>'Carga',              'icon'=>'package-check',    'url'=>route('cargas.index'),       'active'=>request()->routeIs('cargas.*'),     'perm'=>'cargas'],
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

    let reiPdfAlertaTimer = null;

    function limpiarAnimacionPdf(){
        if (reiPdfAlertaTimer) clearInterval(reiPdfAlertaTimer);
        reiPdfAlertaTimer = null;
    }

    function mostrarAlertaPdf(texto){
        limpiarAnimacionPdf();
        const estados = [
            'Preparando datos del documento…',
            'Renderizando el diseño en alta calidad…',
            'Procesando tipografías, líneas y colores…',
            'Armando el archivo PDF…',
            'Finalizando la descarga…'
        ];
        Swal.fire({
            html:`
                <div class="rei-pdf-work">
                    <div class="rei-pdf-brandline"><span></span><span></span><span></span></div>
                    <div class="rei-pdf-docwrap">
                        <div class="rei-pdf-doc"><span class="rei-pdf-scan"></span></div>
                        <span class="rei-pdf-pulse"></span>
                    </div>
                    <h2 class="rei-pdf-title">Generando PDF</h2>
                    <div class="rei-pdf-subtitle">${texto || 'Preparando el documento en alta calidad'}</div>
                    <div class="rei-pdf-progress" aria-hidden="true"></div>
                    <div class="rei-pdf-status"><span class="rei-pdf-status-dot"></span><span id="reiPdfStatus">${estados[0]}</span></div>
                    <div class="rei-pdf-hint">El sistema está trabajando. No cierres esta ventana.</div>
                </div>`,
            customClass:{popup:'rei-pdf-popup'},
            allowOutsideClick:false,
            allowEscapeKey:false,
            showConfirmButton:false,
            didOpen:()=>{
                let i=0;
                reiPdfAlertaTimer=setInterval(function(){
                    i=(i+1)%estados.length;
                    const el=document.getElementById('reiPdfStatus');
                    if(el){
                        el.style.opacity='0';
                        setTimeout(function(){ if(el){el.textContent=estados[i];el.style.opacity='1';} },120);
                    }
                },1350);
            },
            willClose:limpiarAnimacionPdf
        });
    }

    function crearGeneradorPdfRapido(cfg){
        let iframe = null;
        let urlActual = '';
        let listo = false;
        let pendiente = false;
        let generando = false;
        let timer = null;
        let preloadTimer = null;

        function limpiarTimer(){
            if (timer) clearTimeout(timer);
            timer = null;
        }

        function destruirIframe(){
            if (preloadTimer) clearTimeout(preloadTimer);
            preloadTimer = null;
            limpiarTimer();
            if (iframe) iframe.remove();
            iframe = null;
            urlActual = '';
            listo = false;
            pendiente = false;
        }

        function crearIframe(enlace){
            const href = enlace.href;
            if (iframe && urlActual === href) return;
            destruirIframe();

            iframe = document.createElement('iframe');
            urlActual = href;
            iframe.src = href;
            iframe.setAttribute('aria-hidden','true');
            iframe.style.position='fixed';
            iframe.style.width='1px';
            iframe.style.height='1px';
            iframe.style.opacity='0';
            iframe.style.pointerEvents='none';
            iframe.style.border='0';
            iframe.style.left='-9999px';
            document.body.appendChild(iframe);
        }

        function precargar(enlace, demora = 100){
            if (!enlace || generando) return;
            if (iframe && urlActual === enlace.href) return;
            if (preloadTimer) clearTimeout(preloadTimer);
            preloadTimer = setTimeout(function(){
                crearIframe(enlace);
            }, demora);
        }

        function arrancar(){
            if (!iframe || !listo || !pendiente) return;
            pendiente = false;
            iframe.contentWindow.postMessage({type:cfg.startType}, window.location.origin);
        }

        document.addEventListener('pointerover', function(e){
            const enlace = e.target.closest ? e.target.closest(cfg.selector) : null;
            if (enlace) precargar(enlace, 120);
        }, true);

        document.addEventListener('focusin', function(e){
            const enlace = e.target.closest ? e.target.closest(cfg.selector) : null;
            if (enlace) precargar(enlace, 0);
        }, true);

        // En táctil empieza a cargar desde que el dedo baja, antes del click.
        document.addEventListener('pointerdown', function(e){
            const enlace = e.target.closest ? e.target.closest(cfg.selector) : null;
            if (enlace) precargar(enlace, 0);
        }, true);

        document.addEventListener('click', function(e){
            const enlace = e.target.closest ? e.target.closest(cfg.selector) : null;
            if (!enlace) return;
            e.preventDefault();

            // Evita dobles clics y dos descargas simultáneas del mismo documento.
            if (generando) return;
            generando = true;
            pendiente = true;

            mostrarAlertaPdf(cfg.texto);

            crearIframe(enlace);
            // crearIframe reinicia pendiente; volvemos a marcarlo para arrancar al recibir READY.
            pendiente = true;
            arrancar();

            timer = setTimeout(function(){
                generando = false;
                destruirIframe();
                limpiarAnimacionPdf();
                Swal.fire({icon:'warning', title:'No se pudo generar', text:'La generación del PDF tardó demasiado. Inténtalo nuevamente.', confirmButtonColor:'#0B3C74'});
            }, cfg.timeout || 60000);
        }, true);

        window.addEventListener('message', function(e){
            if (e.origin !== window.location.origin || !e.data || !e.data.type) return;
            if (!iframe || e.source !== iframe.contentWindow) return;

            if (e.data.type === cfg.readyType) {
                listo = true;
                arrancar();
                return;
            }
            if (e.data.type === cfg.okType) {
                limpiarTimer();
                generando = false;
                pendiente = false;
                Swal.close();
                // Conservamos el iframe listo: una segunda descarga del mismo documento
                // no vuelve a cargar Laravel, Vite, fuentes ni logos.
                return;
            }
            if (e.data.type === cfg.errorType) {
                const mensaje = e.data.message || 'No se pudo generar el PDF.';
                generando = false;
                destruirIframe();
                limpiarAnimacionPdf();
                Swal.fire({icon:'warning', title:'No se pudo generar', text:mensaje, confirmButtonColor:'#0B3C74'});
            }
        });
    }


    // ===== PDF individual de Orden de Trabajo: precarga + generación HD =====
    crearGeneradorPdfRapido({
        selector:'[data-orden-pdf]',
        readyType:'rei-orden-pdf-ready',
        startType:'rei-orden-pdf-start',
        okType:'rei-orden-pdf-ok',
        errorType:'rei-orden-pdf-error',
        texto:'Preparando las 2 páginas de la Orden de Trabajo',
        timeout:60000
    });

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
            mostrarAlertaPdf('Preparando la boleta en alta calidad');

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
                limpiarAnimacionPdf();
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
                limpiarAnimacionPdf();
                Swal.fire({ icon:'warning', title:'No se pudo generar', text:mensaje, confirmButtonColor:'#0B3C74' });
            }
        });
    })();


    // ===== PDF individual de Despacho: precarga + generación HD =====
    crearGeneradorPdfRapido({
        selector:'[data-despacho-pdf]',
        readyType:'rei-despacho-pdf-ready',
        startType:'rei-despacho-pdf-start',
        okType:'rei-despacho-pdf-ok',
        errorType:'rei-despacho-pdf-error',
        texto:'Preparando el diseño del despacho',
        timeout:45000
    });


    // ===== PDF individual de Certificado: precarga + generación HD =====
    crearGeneradorPdfRapido({
        selector:'[data-certificado-pdf]',
        readyType:'rei-certificado-pdf-ready',
        startType:'rei-certificado-pdf-start',
        okType:'rei-certificado-pdf-ok',
        errorType:'rei-certificado-pdf-error',
        texto:'Preparando el diseño del certificado',
        timeout:45000
    });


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
