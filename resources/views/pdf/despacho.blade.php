<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
@php
    $p = $perfil ?? \App\Models\PerfilNegocio::actual();
    $azul = $p->color_primario ?: '#0B3C74';
    $oro  = $p->color_secundario ?: '#c9971f';
    $logo = (!empty($p->logo) && file_exists(public_path('storage/'.$p->logo))) ? public_path('storage/'.$p->logo) : null;
    $logoPyme = (!empty($p->logo_pyme) && file_exists(public_path('storage/'.$p->logo_pyme))) ? public_path('storage/'.$p->logo_pyme) : null;
    $ot = $despacho->ordenTrabajo;
    $cert = optional($ot)->certificados->first();
    $verif = $despacho->verificacion ?? [];
@endphp
<style>
    @page { margin: 16mm 15mm; }
    body { font-family: sans-serif; color:#111; font-size:13px; }
    .encab { width:100%; }
    .encab td { vertical-align:middle; height:64px; }
    .ph { border:1px dashed #cfd6df; color:#b6bec9; font-size:9px; text-align:center; padding:20px 0; display:inline-block; }
    .rule1 { border-bottom:2.4px solid {{ $azul }}; margin-top:8px; }
    .rule2 { border-bottom:1px solid {{ $oro }}; margin-top:2px; margin-bottom:8px; }
    .doc-tit { font-weight:bold; font-size:19px; color:#111; margin-top:8px; }
    .meta { font-size:12px; color:#222; line-height:1.7; margin-top:6px; }
    .meta b { color:#111; }
    .bigh { font-weight:bold; font-size:18px; color:#111; letter-spacing:.5px; margin:24px 0 12px; }
    .sec { font-weight:bold; font-size:14px; color:{{ $azul }}; margin:22px 0 8px; }
    .secline { border-bottom:1.4px solid {{ $oro }}; width:52px; margin-bottom:10px; }
    table.datos { width:100%; border-collapse:collapse; }
    table.datos td { padding:9px 4px; font-size:13px; border-bottom:1px solid #eef1f5; }
    table.datos td.k { color:#111; width:40%; }
    table.datos td.v { color:#000; font-weight:bold; }
    table.verif { width:100%; border-collapse:collapse; margin-top:4px; }
    table.verif th { background:#f4f7fb; color:#111; font-weight:bold; text-align:left; padding:9px; border:1px solid #dce4ef; font-size:12px; }
    table.verif td { padding:11px 8px; border:1px solid #e6ebf2; font-size:12.5px; }
    .chk { text-align:center; font-weight:bold; width:46px; }
    table.aprob { width:100%; margin-top:14px; }
    table.aprob td { width:33%; padding:0 10px; vertical-align:top; }
    .frol-top { font-weight:bold; font-size:13px; color:#111; margin-bottom:6px; }
    .fnombre { font-size:12px; color:#111; margin-bottom:0; }
    .firma-wrap { margin-top:18px; }
    .firma-cel { border-bottom:1px solid #222; height:28px; font-size:1px; }
    .firma-lbl { text-align:center; font-size:11px; color:#333; margin-top:6px; }
</style>
</head>
<body>

{{-- ===================== HOJA 1 ===================== --}}
<table class="encab"><tr>
    <td style="width:50%; text-align:left">
        @if($logo)<img src="{{ $logo }}" style="height:58px">@else<div class="ph" style="width:150px">LOGO EMPRESA</div>@endif
    </td>
    <td style="width:50%; text-align:right">
        @if($logoPyme)<img src="{{ $logoPyme }}" style="height:58px">@else<div class="ph" style="width:110px">LOGO PYME</div>@endif
    </td>
</tr></table>
<div class="rule1"></div>
<div class="rule2"></div>

<div class="doc-tit">Registro de Despacho de Envases</div>
<div class="meta">
    <b>Código:</b> {{ $despacho->codigo ?? 'FR001' }} &nbsp;&nbsp; <b>Versión:</b> 1.0<br>
    <b>Proceso:</b> Despacho de Producto Terminado<br>
    <b>Empresa:</b> {{ $p->nombre ?? 'Reciclaje Envases Industriales' }}
</div>

<div class="bigh">REGISTRO DE DESPACHO</div>

<div class="sec">1. Información General</div><div class="secline"></div>
<table class="datos">
    <tr><td class="k">N.º de Registro:</td>       <td class="v">{{ $despacho->numero }}</td></tr>
    <tr><td class="k">Fecha:</td>                 <td class="v">{{ optional($despacho->fecha)->format('d-m-Y') }}</td></tr>
    <tr><td class="k">Hora de salida:</td>        <td class="v">{{ $despacho->hora_salida ?? '' }}</td></tr>
    <tr><td class="k">Orden de Trabajo (OT):</td> <td class="v">{{ $ot->numero ?? '' }}</td></tr>
    <tr><td class="k">Factura N.º:</td>           <td class="v">{{ $despacho->factura ?? '' }}</td></tr>
    <tr><td class="k">Orden de compra:</td>       <td class="v">{{ $despacho->orden_compra ?? '' }}</td></tr>
    <tr><td class="k">Cliente:</td>               <td class="v">{{ $despacho->cliente ?? '' }}</td></tr>
    <tr><td class="k">Contacto del cliente:</td>  <td class="v">{{ $despacho->contacto ?? '' }}</td></tr>
    <tr><td class="k">Teléfono:</td>              <td class="v">{{ $despacho->telefono ?? '' }}</td></tr>
    <tr><td class="k">Dirección de entrega:</td>  <td class="v">{{ $despacho->direccion_entrega ?? '' }}</td></tr>
</table>

<div class="sec">2. Detalle transporte</div><div class="secline"></div>
<table class="datos">
    <tr><td class="k">Transportista:</td>     <td class="v">{{ $despacho->transportista ?? '' }}</td></tr>
    <tr><td class="k">Placa del vehículo:</td><td class="v">{{ $despacho->placa ?? '' }}</td></tr>
    <tr><td class="k">Conductor:</td>         <td class="v">{{ $despacho->conductor ?? '' }}</td></tr>
</table>

{{-- ===================== HOJA 2 ===================== --}}
<div style="page-break-before:always"></div>

<table class="encab"><tr>
    <td style="width:50%; text-align:left">
        @if($logo)<img src="{{ $logo }}" style="height:58px">@else<div class="ph" style="width:150px">LOGO EMPRESA</div>@endif
    </td>
    <td style="width:50%; text-align:right">
        @if($logoPyme)<img src="{{ $logoPyme }}" style="height:58px">@else<div class="ph" style="width:110px">LOGO PYME</div>@endif
    </td>
</tr></table>
<div class="rule1"></div>
<div class="rule2"></div>

<div class="sec">3. Verificación de Calidad Antes del Despacho</div><div class="secline"></div>
<table class="verif">
    <tr><th style="width:48%">Requisito</th><th class="chk">Sí</th><th class="chk">No</th><th>Observaciones</th></tr>
    @foreach (\App\Models\Despacho::listaRequisitos() as $i => $req)
        @php $v = $verif[$i] ?? []; $m = $v['si'] ?? null; @endphp
        <tr>
            <td>{{ $req }}</td>
            <td class="chk">{{ ($m === '1' || $m === 1) ? 'X' : '' }}</td>
            <td class="chk">{{ ($m === '0' || $m === 0) ? 'X' : '' }}</td>
            <td>{{ $v['obs'] ?? '' }}</td>
        </tr>
    @endforeach
</table>

<div class="sec">4. Documentos Entregados</div><div class="secline"></div>
@php $ccod = $cert ? ($cert->codigo ?: ($cert->consecutivo ?: null)) : null; @endphp
<table class="verif">
    <tr><th style="width:76%">Documento</th><th class="chk">Sí</th><th class="chk">No</th></tr>
    <tr>
        <td>Certificado de Reacondicionamiento ({{ $ccod ?: 'CRI' }})</td>
        <td class="chk">{{ $despacho->doc_certificado ? 'X' : '' }}</td>
        <td class="chk"></td>
    </tr>
</table>

<div class="sec">6. Aprobaciones</div><div class="secline"></div>
<table class="aprob"><tr>
    <td style="width:33.33%">
        <div class="frol-top">Reciclaje Envases (Gerente)</div>
        <div class="fnombre">Nombre: {{ $despacho->firma_reciclaje ?? '' }}</div>
        <div class="firma-wrap"><table style="width:100%"><tr><td class="firma-cel">&nbsp;</td></tr></table></div>
        <div class="firma-lbl">Firma</div>
    </td>
    <td style="width:33.33%">
        <div class="frol-top">Cliente (recibe)</div>
        <div class="fnombre">Nombre: {{ $despacho->firma_cliente ?? '' }}</div>
        <div class="firma-wrap"><table style="width:100%"><tr><td class="firma-cel">&nbsp;</td></tr></table></div>
        <div class="firma-lbl">Firma</div>
    </td>
    <td style="width:33.34%">
        <div class="frol-top">Chofer</div>
        <div class="fnombre">Nombre: {{ $despacho->firma_chofer ?? '' }}</div>
        <div class="firma-wrap"><table style="width:100%"><tr><td class="firma-cel">&nbsp;</td></tr></table></div>
        <div class="firma-lbl">Firma</div>
    </td>
</tr></table>

</body>
</html>
