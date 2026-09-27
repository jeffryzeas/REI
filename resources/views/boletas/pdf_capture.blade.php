<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Generando PDF · Boleta {{ $boleta->numero }}</title>
    <style>
        html, body { margin:0; padding:0; width:100%; height:100%; }
        body { font-family:Arial,Helvetica,sans-serif; background:#f3f6fb; overflow:hidden; }
        .rei-loading {
            position:fixed; inset:0; z-index:99999; display:flex; align-items:center;
            justify-content:center; background:#f3f6fb;
        }
        .rei-loading-box { text-align:center; color:#082a52; }
        .rei-spinner {
            width:52px; height:52px; margin:0 auto 16px; border-radius:50%;
            border:5px solid #d7e5f5; border-top-color:#0B3C74;
            animation:rei-spin .8s linear infinite;
        }
        .rei-loading-title { font-size:18px; font-weight:700; }
        .rei-loading-sub { font-size:12px; color:#70819a; margin-top:6px; }
        @keyframes rei-spin { to { transform:rotate(360deg); } }

        /* La boleta existe y se renderiza, pero nunca se muestra al usuario. */
        #rei-capture-stage {
            position:fixed; left:-12000px; top:0; width:840px;
            background:#fff; padding:20px; box-sizing:border-box; overflow:visible; z-index:-1;
        }

        .rei-error { display:none; max-width:460px; padding:24px; text-align:center; }
        .rei-error h2 { margin:0 0 8px; color:#991b1b; font-size:18px; }
        .rei-error p { margin:0 0 16px; color:#64748b; font-size:13px; line-height:1.5; }
        .rei-error a, .rei-error button {
            display:inline-block; border:0; border-radius:9px; padding:10px 14px;
            font-weight:700; font-size:13px; cursor:pointer; text-decoration:none;
        }
        .rei-error button { background:#0B3C74; color:#fff; }
        .rei-error a { background:#fff; color:#0B3C74; border:1px solid #cbd5e1; margin-left:6px; }
    </style>
</head>
<body>
    <div class="rei-loading" id="reiLoading">
        <div class="rei-loading-box" id="reiLoadingBox">
            <div class="rei-spinner"></div>
            <div class="rei-loading-title">Generando PDF…</div>
            <div class="rei-loading-sub">Un momento por favor</div>
        </div>
        <div class="rei-error" id="reiError">
            <h2>No se pudo generar el PDF</h2>
            <p id="reiErrorText">Ocurrió un problema inesperado.</p>
            <button type="button" onclick="generarBoletaPdf()">Intentar de nuevo</button>
            <a href="{{ route('boletas.show', $boleta) }}">Volver</a>
        </div>
    </div>

    <div id="rei-capture-stage">
        @include('boletas._documento', ['boleta' => $boleta, 'modoPdf' => true])
    </div>

<script>
const REI_PDF_URL = @json(route('boletas.pdfImagen', $boleta));
const REI_CSRF = @json(csrf_token());

function mostrarError(mensaje) {
    document.getElementById('reiLoadingBox').style.display = 'none';
    const error = document.getElementById('reiError');
    error.style.display = 'block';
    document.getElementById('reiErrorText').textContent = mensaje || 'Ocurrió un problema inesperado.';
}

function mostrarLoading() {
    document.getElementById('reiError').style.display = 'none';
    document.getElementById('reiLoadingBox').style.display = 'block';
}

function esperarImagenes(contenedor) {
    const imagenes = Array.from(contenedor.querySelectorAll('img'));
    return Promise.all(imagenes.map(img => {
        if (img.complete && img.naturalWidth > 0) return Promise.resolve();
        return new Promise(resolve => {
            const terminar = () => resolve();
            img.addEventListener('load', terminar, { once:true });
            img.addEventListener('error', terminar, { once:true });
        });
    }));
}

function cargarSvgComoImagen(svg) {
    return new Promise((resolve, reject) => {
        // Usamos data URI en lugar de blob URL para mantener el recurso
        // completamente autocontenido y evitar contaminar el canvas.
        const src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
        const img = new Image();
        img.onload = () => resolve(img);
        img.onerror = () => reject(new Error('No se pudo preparar la imagen de la boleta.'));
        img.src = src;
    });
}

async function capturarBoletaLocal() {
    const original = document.getElementById('rei-capture-stage');
    await esperarImagenes(original);
    await new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve)));

    const rect = original.getBoundingClientRect();
    const ancho = Math.ceil(Math.max(original.scrollWidth, rect.width, 840));
    const alto  = Math.ceil(Math.max(original.scrollHeight, rect.height));

    const clon = original.cloneNode(true);
    clon.removeAttribute('id');
    clon.style.position = 'static';
    clon.style.left = 'auto';
    clon.style.top = 'auto';
    clon.style.width = ancho + 'px';
    clon.style.height = alto + 'px';
    clon.style.margin = '0';
    clon.style.padding = '20px';
    clon.style.boxSizing = 'border-box';
    clon.style.background = '#ffffff';
    clon.style.overflow = 'visible';
    clon.style.zIndex = 'auto';

    // Seguridad adicional: la plantilla en modoPdf ya entrega el logo como
    // data URI. Si apareciera otra imagen externa, se elimina de la captura
    // antes de crear el canvas para impedir un canvas contaminado.
    Array.from(clon.querySelectorAll('img')).forEach(img => {
        const src = String(img.getAttribute('src') || '');
        if (!src.startsWith('data:image/')) img.remove();
    });

    const serializado = new XMLSerializer().serializeToString(clon);
    const svg = `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="${ancho}" height="${alto}" viewBox="0 0 ${ancho} ${alto}">
  <foreignObject x="0" y="0" width="100%" height="100%">
    <div xmlns="http://www.w3.org/1999/xhtml" style="margin:0;padding:0;background:#fff;width:${ancho}px;height:${alto}px;box-sizing:border-box;overflow:hidden;">${serializado}</div>
  </foreignObject>
</svg>`;

    const imagenSvg = await cargarSvgComoImagen(svg);

    const escala = 2.5;
    const canvas = document.createElement('canvas');
    canvas.width = Math.round(ancho * escala);
    canvas.height = Math.round(alto * escala);

    const ctx = canvas.getContext('2d', { alpha:false });
    if (!ctx) throw new Error('El navegador no pudo preparar la impresión.');

    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    ctx.drawImage(imagenSvg, 0, 0, canvas.width, canvas.height);

    return await new Promise((resolve, reject) => {
        try {
            canvas.toBlob(blob => {
                if (blob && blob.size > 1000) resolve(blob);
                else reject(new Error('No se pudo crear la imagen de impresión.'));
            }, 'image/jpeg', 0.96);
        } catch (e) {
            reject(e);
        }
    });
}

async function generarBoletaPdf() {
    mostrarLoading();

    try {
        const jpg = await capturarBoletaLocal();

        const datos = new FormData();
        datos.append('_token', REI_CSRF);
        datos.append('imagen', jpg, 'boleta-{{ preg_replace('/[^A-Za-z0-9_-]/', '-', $boleta->numero) }}.jpg');

        const respuesta = await fetch(REI_PDF_URL, {
            method: 'POST',
            body: datos,
            credentials: 'same-origin',
            headers: { 'Accept':'application/pdf' }
        });

        if (!respuesta.ok) {
            throw new Error('El servidor no pudo crear el PDF.');
        }

        const pdf = await respuesta.blob();
        if (!pdf || pdf.size < 1000 || !String(pdf.type || '').includes('pdf')) {
            throw new Error('El PDF generado no es válido.');
        }

        const url = URL.createObjectURL(pdf);
        const enlace = document.createElement('a');
        enlace.href = url;
        const ahora = new Date();
        const z = (n,l=2) => String(n).padStart(l,'0');
        const sello = `${ahora.getFullYear()}${z(ahora.getMonth()+1)}${z(ahora.getDate())}-${z(ahora.getHours())}${z(ahora.getMinutes())}${z(ahora.getSeconds())}-${z(ahora.getMilliseconds(),3)}`;
        enlace.download = 'boleta-{{ preg_replace('/[^A-Za-z0-9_-]/', '-', $boleta->numero) }}-' + sello + '.pdf';
        enlace.style.display = 'none';
        document.body.appendChild(enlace);
        enlace.click();
        enlace.remove();
        setTimeout(() => URL.revokeObjectURL(url), 60000);

        // Si la generación se está ejecutando dentro del iframe invisible de
        // la aplicación, avisamos a la ventana principal para cerrar el loading.
        if (window.parent && window.parent !== window) {
            window.parent.postMessage({ type:'rei-boleta-pdf-ok' }, window.location.origin);
        } else {
            document.querySelector('.rei-loading-title').textContent = 'PDF descargado';
            document.querySelector('.rei-loading-sub').textContent = 'Ya puedes cerrar esta página.';
            document.querySelector('.rei-spinner').style.display = 'none';
        }
    } catch (error) {
        console.error(error);
        const mensaje = error && error.name === 'SecurityError'
            ? 'El navegador bloqueó una imagen de la boleta. Vuelve a intentarlo.'
            : (error && error.message ? error.message : 'Ocurrió un problema al generar el PDF.');
        if (window.parent && window.parent !== window) {
            window.parent.postMessage({ type:'rei-boleta-pdf-error', message:mensaje }, window.location.origin);
        }
        mostrarError(mensaje);
    }
}

document.addEventListener('DOMContentLoaded', generarBoletaPdf);
</script>
</body>
</html>
