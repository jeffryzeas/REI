<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
@php
    $p = $perfil ?? \App\Models\PerfilNegocio::actual();
    $azul = $p->color_primario ?: '#0B3C74';
    $oro  = $p->color_secundario ?: '#c9971f';
    $azulClaro = '#2f6fb0';
    $logo = (!empty($p->logo) && file_exists(public_path('storage/'.$p->logo))) ? public_path('storage/'.$p->logo) : null;
    $logoPyme = (!empty($p->logo_pyme) && file_exists(public_path('storage/'.$p->logo_pyme))) ? public_path('storage/'.$p->logo_pyme) : null;
@endphp
<style>
    @page { margin: 16mm 15mm; }
    body { font-family: sans-serif; color:#1a1a1a; font-size:12px; }

    /* Cabecera: solo logos */
    .encab { width:100%; }
    .encab td { vertical-align:middle; height:66px; }
    .ph { border:1px dashed #cfd6df; color:#b6bec9; font-size:9px; text-align:center; padding:20px 0; border-radius:6px; }

    .rule1 { border-bottom:2.4px solid {{ $azul }}; margin-top:8px; }
    .rule2 { border-bottom:1px solid {{ $oro }}; margin-top:2px; }

    .titulo { text-align:center; color:{{ $azul }}; font-weight:bold; font-size:20px; letter-spacing:1.5px; margin-top:30px; }
    .subt { text-align:center; font-weight:bold; font-size:11px; color:#111; margin-top:4px; letter-spacing:2px; }

    .h2 { color:{{ $azulClaro }}; font-weight:bold; font-size:13px; letter-spacing:.5px; margin:0 0 2px; }
    .h2line { border-bottom:1.4px solid {{ $oro }}; width:46px; margin-bottom:9px; }

    table.datos { width:100%; border-collapse:collapse; }
    table.datos td { padding:8px 6px; font-size:13px; border-bottom:1px solid #eef1f5; }
    table.datos td.k { color:#111; width:36%; letter-spacing:.3px; }
    table.datos td.v { color:#111; font-weight:bold; }

    table.envases { width:100%; border-collapse:collapse; }
    table.envases th { color:#111; font-weight:bold; font-size:11px; letter-spacing:.5px; text-align:left; padding:6px; background:#f4f7fb; border-bottom:1px solid #e3e9f1; }
    table.envases td { padding:9px 6px; font-size:12.5px; border-bottom:1px solid #eef1f5; }

    .decl { font-size:12.5px; line-height:1.7; color:#2a2a2a; text-align:justify; }

    table.firmas { width:100%; }
    table.firmas td { text-align:center; padding:0 10px; }
    .frol { font-size:11px; color:#111; margin-top:1px; }
    .fline { border-top:1px solid #333; padding-top:5px; margin:0 4px; }

    .lema { text-align:center; color:{{ $azul }}; font-style:italic; font-size:11px; line-height:1.6; }
    .lemaline { border-top:1px solid #e3e9f1; width:180px; margin:0 auto 10px; }
</style>
</head>
<body>

{{-- Cabecera: solo los dos logos --}}
<table class="encab"><tr>
    <td style="width:50%; text-align:left">
        @if($logo)<img src="{{ $logo }}" style="height:60px">@else<div class="ph" style="width:150px; display:inline-block">LOGO EMPRESA</div>@endif
    </td>
    <td style="width:50%; text-align:right">
        @if($logoPyme)<img src="{{ $logoPyme }}" style="height:60px">@else<div class="ph" style="width:110px; display:inline-block">LOGO PYME</div>@endif
    </td>
</tr></table>
<div class="rule1"></div>
<div class="rule2"></div>

<div class="titulo">CERTIFICADO DE REACONDICIONAMIENTO</div>
<table align="center" style="width:70px; margin-top:8px"><tr><td style="border-bottom:2px solid {{ $oro }}"></td></tr></table>
<div class="subt">{{ strtoupper($p->nombre ?? 'RECICLAJE ENVASES INDUSTRIALES') }}</div>

<div style="height:28px"></div>

<table class="datos">
    <tr><td class="k">Código</td>            <td class="v">{{ $certificado->codigo ?? '—' }}</td></tr>
    <tr><td class="k">Consecutivo</td>       <td class="v">{{ $certificado->consecutivo }}</td></tr>
    <tr><td class="k">Cliente</td>           <td class="v">{{ $certificado->cliente ?? '—' }}</td></tr>
    <tr><td class="k">Orden de Trabajo</td>  <td class="v">{{ $certificado->ordenTrabajo->numero ?? '—' }}</td></tr>
    <tr><td class="k">Lote</td>              <td class="v">{{ $certificado->lote ?? '—' }}</td></tr>
    <tr><td class="k">Fecha de Entrega</td>  <td class="v">{{ optional($certificado->fecha_entrega)->format('d/m/Y') }}</td></tr>
</table>

<div style="height:30px"></div>

<div class="h2">Detalle de Envases</div><div class="h2line"></div>
<table class="envases">
    <tr><th style="width:45%">TIPO</th><th style="width:30%">CAPACIDAD</th><th style="width:25%">CANTIDAD</th></tr>
    <tr>
        <td>{{ $certificado->tipo_envase }}</td>
        <td>{{ $certificado->capacidad }}</td>
        <td>{{ $certificado->cantidad ?? '________________' }}</td>
    </tr>
</table>

<div style="height:30px"></div>

<div class="h2">Declaración</div><div class="h2line"></div>
<div class="decl">{{ $certificado->declaracion ?? 'Se certifica que el lote fue reacondicionado conforme a los procedimientos internos y cumple los requisitos de calidad.' }}</div>

<div style="height:80px"></div>

<table class="firmas"><tr>
    <td style="width:33%">
        <div style="height:40px"></div>
        <div class="fline"><div style="height:12px"></div><div class="frol">Inspector de Calidad</div></div>
    </td>
    <td style="width:33%">
        <div style="height:40px"></div>
        <div class="fline"><div style="height:12px"></div><div class="frol">Gerente General</div></div>
    </td>
    <td style="width:33%">
        <div style="height:40px"></div>
        <div class="fline"><div style="height:12px"></div><div class="frol">Recibido por el Cliente</div></div>
    </td>
</tr></table>

<div style="height:60px"></div>

<div class="lemaline"></div>
<div class="lema">"{{ $p->frase_pdf ?? 'Garantizamos trazabilidad en todos nuestros procesos así protegemos la salud y el ambiente' }}"</div>

</body>
</html>
