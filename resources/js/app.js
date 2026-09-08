import './bootstrap';

import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import { createIcons, icons } from 'lucide';

// Exponer las librerías globalmente (las vistas usan Swal y lucide.createIcons()).
window.Alpine = Alpine;
window.Swal = Swal;
window.lucide = { createIcons: () => createIcons({ icons }) };

Alpine.start();

// ===== Funciones globales usadas desde onclick en el HTML =====
window.toggleSidebar = function () {
    const menu = document.getElementById('appSidebar');
    const fondo = document.getElementById('sidebarOverlay');
    if (!menu) return;
    const abierto = menu.classList.toggle('-translate-x-full') === false;
    if (fondo) fondo.classList.toggle('hidden', !abierto);
    document.body.style.overflow = abierto ? 'hidden' : '';
};

function reiIconoModo() {
    const oscuro = document.documentElement.classList.contains('dark');
    document.getElementById('reiIconoOscuro')?.classList.toggle('hidden', oscuro);
    document.getElementById('reiIconoClaro')?.classList.toggle('hidden', !oscuro);
}
window.reiModoOscuro = function () {
    const oscuro = document.documentElement.classList.toggle('dark');
    localStorage.setItem('rei-tema', oscuro ? 'oscuro' : 'claro');
    reiIconoModo();
};

// Marca en verde los campos que tienen datos
function reiMarcarLlenos(scope) {
    (scope || document).querySelectorAll('input, select, textarea').forEach(function (el) {
        if (['checkbox', 'radio', 'file', 'hidden', 'submit', 'button'].includes(el.type)) return;
        var pintar = function () {
            var v = (el.value || '').toString().trim();
            el.classList.toggle('rei-lleno', v !== '');
        };
        pintar();
        el.addEventListener('input', pintar);
        el.addEventListener('change', pintar);
    });
}

// ===== Barra de carga (no bloquea) =====
(function () {
    var bar = document.getElementById('reiLoad');
    var timer;
    window.__reiStartLoad = function () {
        if (!bar) return;
        bar.style.width = '0';
        var p = 8;
        bar.style.width = p + '%';
        clearInterval(timer);
        timer = setInterval(function () {
            p += Math.max(0.5, (90 - p) * 0.08);
            if (p >= 90) { p = 90; clearInterval(timer); }
            bar.style.width = p + '%';
        }, 200);
    };
    document.addEventListener('submit', function (e) {
        if (e.target && e.target.method && e.target.method.toLowerCase() !== 'get' && !e.target.getAttribute('data-confirm')) window.__reiStartLoad();
    }, true);
    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('a') : null;
        if (a && a.href && a.target !== '_blank' && !a.href.includes('#') && a.origin === location.origin) window.__reiStartLoad();
    }, true);
    window.addEventListener('pageshow', function () {
        if (bar) { clearInterval(timer); bar.style.width = '100%'; setTimeout(function () { bar.style.width = '0'; }, 300); }
    });
})();

// ===== Confirmaciones bonitas (SweetAlert) =====
document.addEventListener('submit', function (e) {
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
    }).then(function (r) { if (r.isConfirmed) { form.submit(); } });
}, true);

// Login: mostrar/ocultar contraseña (si existe en la página)
window.reiVerClave = function (btn) {
    var inp = btn.parentElement.querySelector('input');
    if (inp) inp.type = inp.type === 'password' ? 'text' : 'password';
};

// ===== Inicialización al cargar =====
function reiInit() {
    window.lucide.createIcons();
    reiIconoModo();
    reiMarcarLlenos(document);

    // Buscador del menú
    var b = document.getElementById('reiBuscarMenu');
    var vacio = document.getElementById('reiMenuVacio');
    if (b) {
        var norm = function (t) { return (t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); };
        b.addEventListener('input', function () {
            var q = norm(b.value.trim());
            var vis = 0;
            document.querySelectorAll('.rei-item-menu').forEach(function (a) {
                var ok = q === '' || norm(a.dataset.menuTexto).includes(q);
                a.classList.toggle('hidden', !ok);
                if (ok) vis++;
            });
            if (vacio) vacio.classList.toggle('hidden', vis > 0);
        });
    }

    // Mensajes flash (éxito / aviso) desde atributos del body
    var body = document.body;
    if (body.dataset.ok) Swal.fire({ icon: 'success', title: 'Listo', text: body.dataset.ok, confirmButtonColor: '#0B3C74' });
    if (body.dataset.error) Swal.fire({ icon: 'warning', title: 'Atención', text: body.dataset.error, confirmButtonColor: '#0B3C74' });
}

if (document.readyState !== 'loading') reiInit();
else document.addEventListener('DOMContentLoaded', reiInit);
