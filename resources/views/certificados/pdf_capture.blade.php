<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Generando PDF · Certificado {{ $certificado->consecutivo }}</title>
    @vite('resources/js/pdf.js')
    <style>
        html,body{margin:0;padding:0;width:100%;height:100%}
        body{font-family:"Segoe UI",Arial,sans-serif;background:#f3f6fb;overflow:hidden}
        .rei-loading{position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;background:#f3f6fb}
        .rei-loading-box{text-align:center;color:#0F2A44}
        .rei-spinner{width:52px;height:52px;margin:0 auto 16px;border-radius:50%;border:5px solid #d7e5f5;border-top-color:#1B6B34;animation:rei-spin .8s linear infinite}
        .rei-loading-title{font-size:18px;font-weight:700}.rei-loading-sub{font-size:12px;color:#70819a;margin-top:6px}
        @keyframes rei-spin{to{transform:rotate(360deg)}}
        #rei-cert-stage{position:fixed;left:-12000px;top:0;width:816px;height:1056px;background:#fff;padding:0;margin:0;overflow:hidden}
        .rei-error{display:none;max-width:460px;padding:24px;text-align:center}.rei-error h2{margin:0 0 8px;color:#991b1b;font-size:18px}.rei-error p{margin:0 0 16px;color:#64748b;font-size:13px;line-height:1.5}.rei-error a,.rei-error button{display:inline-block;border:0;border-radius:9px;padding:10px 14px;font-weight:700;font-size:13px;cursor:pointer;text-decoration:none}.rei-error button{background:#0F2A44;color:#fff}.rei-error a{background:#fff;color:#0F2A44;border:1px solid #cbd5e1;margin-left:6px}
    </style>
</head>
<body>
<div class="rei-loading">
  <div class="rei-loading-box" id="reiLoadingBox"><div class="rei-spinner"></div><div class="rei-loading-title">Generando PDF en alta calidad…</div><div class="rei-loading-sub">Preparando Certificado a ~300 DPI</div></div>
  <div class="rei-error" id="reiError"><h2>No se pudo generar el PDF</h2><p id="reiErrorText">Ocurrió un problema inesperado.</p><button type="button" onclick="generarCertificadoPdf()">Intentar de nuevo</button><a href="{{ route('certificados.show',$certificado) }}">Volver</a></div>
</div>
<div id="rei-cert-stage">@include('certificados._pdf_documento',['certificado'=>$certificado])</div>
<script>
function mostrarError(m){document.getElementById('reiLoadingBox').style.display='none';document.getElementById('reiError').style.display='block';document.getElementById('reiErrorText').textContent=m}
function mostrarLoading(){document.getElementById('reiError').style.display='none';document.getElementById('reiLoadingBox').style.display='block'}
let reiPdfEnProceso=false;
async function generarCertificadoPdf(){
    if(reiPdfEnProceso) return;
    reiPdfEnProceso=true;
    mostrarLoading();
    try{
        if(!window.REIPdf) throw new Error('El generador PDF local no está disponible. Ejecuta npm install y npm run build.');
        const documento=document.querySelector('#rei-cert-stage .rei-cert-page');
        await window.REIPdf.save(documento, @json('Certificado-'.preg_replace('/[^A-Za-z0-9_-]/','-',$certificado->consecutivo).'.pdf'), {pages:1});
        if(window.parent&&window.parent!==window){
            window.parent.postMessage({type:'rei-certificado-pdf-ok'},window.location.origin);
        }else{
            document.querySelector('.rei-loading-title').textContent='PDF descargado';
            document.querySelector('.rei-loading-sub').textContent='Generado en calidad de impresión.';
            document.querySelector('.rei-spinner').style.display='none';
        }
        reiPdfEnProceso=false;
    }catch(error){
        reiPdfEnProceso=false;
        console.error(error);const m=error&&error.message?error.message:'Ocurrió un problema al generar el PDF.';
        if(window.parent&&window.parent!==window)window.parent.postMessage({type:'rei-certificado-pdf-error',message:m},window.location.origin);
        mostrarError(m);
    }
}
window.addEventListener('message',function(e){
    if(e.origin!==window.location.origin || !e.data || e.data.type!==@json('rei-certificado-pdf-start')) return;
    generarCertificadoPdf();
});
window.addEventListener('load',function(){
    if(window.parent&&window.parent!==window){
        window.parent.postMessage({type:@json('rei-certificado-pdf-ready')},window.location.origin);
    }else{
        generarCertificadoPdf();
    }
},{once:true});
</script>
</body>
</html>
