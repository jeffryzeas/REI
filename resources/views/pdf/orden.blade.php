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
    $servicios = $orden->servicios ?? [];
    $tocadoServ = !empty($servicios);
    $entregar = $orden->cliente_entregar ?? [];
    $equipos = $orden->equipos ?? [];
    $desechos = $orden->desechos ?? [];
    $epp = $orden->epp ?? [];
    $tipos = ['metalico' => 'Tambor Metálico', 'plastico' => 'Tambor Plástico', 'ibc' => 'Tanqueta IBC'];
@endphp
<style>
    @page { margin: 15mm 14mm; }
    body { font-family: sans-serif; color:#111; font-size:12px; }
    .encab { width:100%; }
    .encab td { vertical-align:middle; height:58px; }
    .ph { border:1px dashed #cfd6df; color:#b6bec9; font-size:9px; text-align:center; padding:18px 0; display:inline-block; }
    .rule1 { border-bottom:2.4px solid {{ $azul }}; margin-top:6px; }
    .rule2 { border-bottom:1px solid {{ $oro }}; margin-top:2px; margin-bottom:8px; }
    .doc-tit { font-weight:bold; font-size:18px; color:#111; }
    .doc-sub { font-weight:bold; font-size:14px; color:{{ $azul }}; margin-top:2px; }
    .meta { font-size:11px; color:#222; line-height:1.6; margin-top:4px; }
    .meta b { color:#111; }
    .h2 { font-weight:bold; font-size:13px; color:{{ $azul }}; margin:18px 0 4px; }
    .h2line { border-bottom:1.3px solid {{ $oro }}; width:48px; margin-bottom:8px; }
    table.datos { width:100%; border-collapse:collapse; }
    table.datos td { padding:7px 4px; font-size:12px; border-bottom:1px solid #eef1f5; vertical-align:top; }
    table.datos td.k { color:#111; width:38%; }
    table.datos td.v { color:#000; font-weight:bold; }
    .descline { border-bottom:1px solid #999; }
    table.chklist { width:100%; border-collapse:collapse; }
    table.chklist th { background:#f4f7fb; color:#111; text-align:left; padding:6px; border:1px solid #dce4ef; font-size:11px; }
    table.chklist td { padding:6px; border:1px solid #eef1f5; font-size:12px; }
    .chk { text-align:center; width:42px; }
    .box { border:1px solid #333; padding:0 4px; margin-right:3px; font-size:11px; }
    table.aprob { width:100%; margin-top:10px; }
    table.aprob td { width:33%; padding:0 8px; vertical-align:top; }
    .frol-top { font-weight:bold; font-size:12px; color:#111; }
    .frol-sub { font-size:10px; color:#333; margin-bottom:4px; }
    .fnombre { font-size:11px; color:#111; margin-bottom:2px; }
    .firma-cel { border-bottom:1px solid #222; padding-top:56px; font-size:1px; }
    .firma-lbl { text-align:center; font-size:10px; color:#333; margin-top:3px; }
    .keep { page-break-inside:avoid; }
</style>
</head>
<body>

{{-- Cabecera --}}
<table class="encab"><tr>
    <td style="width:50%; text-align:left">@if($logo)<img src="{{ $logo }}" style="height:54px">@else<div class="ph" style="width:140px">LOGO EMPRESA</div>@endif</td>
    <td style="width:50%; text-align:right">@if($logoPyme)<img src="{{ $logoPyme }}" style="height:54px">@else<div class="ph" style="width:100px">LOGO PYME</div>@endif</td>
</tr></table>
<div class="rule1"></div>
<div class="rule2"></div>

<div class="doc-tit">{{ strtoupper($p->nombre ?? 'RECICLAJE ENVASES INDUSTRIALES') }}</div>
<div class="doc-sub">ORDEN DE TRABAJO</div>
<div class="meta"><b>Código:</b> {{ $orden->codigo ?? 'OT-001' }} &nbsp;&nbsp; <b>Proceso:</b> Reacondicionamiento de Envases Industriales</div>

<div class="h2">Información General</div><div class="h2line"></div>
<table class="datos">
    <tr><td class="k">N.º Orden de Trabajo:</td><td class="v">{{ $orden->numero }}</td></tr>
    <tr><td class="k">Fecha:</td>               <td class="v">{{ optional($orden->fecha)->format('d/m/Y') }}</td></tr>
    <tr><td class="k">Cliente:</td>             <td class="v">{{ $orden->cliente }}</td></tr>
    <tr><td class="k">Contacto:</td>            <td class="v">{{ $orden->contacto ?? '' }}</td></tr>
    <tr><td class="k">Orden de Compra:</td>     <td class="v">{{ $orden->orden_compra ?? '' }}</td></tr>
    <tr><td class="k">Responsable del Proceso:</td><td class="v">{{ $orden->responsable ?? '' }}</td></tr>
    <tr><td class="k">Supervisor:</td>          <td class="v">{{ $orden->supervisor ?? '' }}</td></tr>
    <tr><td class="k">Prioridad:</td><td class="v">
        @foreach (['alta'=>'Alta','media'=>'Media','baja'=>'Baja'] as $kk => $vv){{ $orden->prioridad === $kk ? '☑' : '☐' }} {{ $vv }} &nbsp;&nbsp; @endforeach
    </td></tr>
</table>

<div class="h2">Información del Lote</div><div class="h2line"></div>
<table class="datos">
    <tr><td class="k">Código del Lote:</td><td class="v">{{ $orden->codigo_lote ?? '' }}</td></tr>
    <tr><td class="k">Tipo de Envase:</td><td class="v">
        @foreach ($tipos as $kk => $vv){{ $orden->tipo_envase === $kk ? '☑' : '☐' }} {{ $vv }} &nbsp;&nbsp; @endforeach
    </td></tr>
    <tr><td class="k">Capacidad:</td><td class="v">{{ $orden->capacidad ?? '' }}</td></tr>
    <tr><td class="k">Cantidad procedencia de los tambores:</td>
        <td class="v"><table style="width:100%"><tr><td style="width:22%">{{ $orden->cant_procedencia ?? '' }}</td><td class="descline">&nbsp;</td></tr></table></td></tr>
    <tr><td class="k">Cantidad para procesar:</td>
        <td class="v"><table style="width:100%"><tr><td style="width:22%">{{ $orden->cant_procesar ?? '' }}</td><td class="descline">&nbsp;</td></tr></table></td></tr>
    <tr><td class="k">Cantidad:</td>
        <td class="v"><table style="width:100%"><tr><td style="width:22%">{{ $orden->cantidad ?? '' }}</td><td class="descline">&nbsp;</td></tr></table></td></tr>
</table>

<div class="h2">Cliente entregar</div><div class="h2line"></div>
<div style="font-size:12px; line-height:1.9">
    @foreach (['Metal','Plásticos','Pichingas','Tanquetas','Cubetas'] as $op){{ in_array($op, $entregar) ? '☑' : '☐' }} {{ $op }} &nbsp;&nbsp; @endforeach
</div>

<div class="h2">Servicios Solicitados</div><div class="h2line"></div>
<table class="chklist">
    <tr><th style="width:70%">Servicio</th><th class="chk">Sí</th><th class="chk">No</th></tr>
    @foreach (\App\Models\OrdenTrabajo::listaServicios() as $s)
        <tr>
            <td>{{ $s }}</td>
            <td class="chk">{{ in_array($s, $servicios) ? 'X' : '' }}</td>
            <td class="chk">{{ ($tocadoServ && !in_array($s, $servicios)) ? 'X' : '' }}</td>
        </tr>
    @endforeach
</table>
<div style="margin-top:6px; font-size:11px"><b>Observación:</b> {{ $orden->observacion_servicios ?? '' }}</div>

{{-- El contenido fluye solo para llenar las hojas sin espacios en blanco --}}

<div class="keep">
<div class="h2">Equipo Utilizado</div><div class="h2line"></div>
<table class="chklist">
    <tr><th style="width:38%">Equipo</th><th style="width:22%">Código</th><th>Estado</th></tr>
    @foreach (\App\Models\OrdenTrabajo::listaEquipos() as $eq)
        @php $val = $equipos[$eq] ?? []; $est = $val['estado'] ?? ''; @endphp
        <tr>
            <td>{{ $eq }}</td>
            <td>{{ $val['codigo'] ?? '' }}</td>
            <td>
                {{ $est === 'Bueno' ? '☑' : '☐' }} Bueno &nbsp;&nbsp; {{ $est === 'Requiere mantenimiento' ? '☑' : '☐' }} Requiere mantenimiento
            </td>
        </tr>
    @endforeach
</table>
</div>

<div class="keep">
<div class="h2">Parámetros del Proceso</div><div class="h2line"></div>
<table class="datos">
    <tr><td class="k">Hora de inicio:</td>      <td class="v">{{ $orden->hora_inicio ?? '' }}</td></tr>
    <tr><td class="k">Hora de finalización:</td><td class="v">{{ $orden->hora_fin ?? '' }}</td></tr>
    <tr><td class="k">Presión de aire:</td>     <td class="v">{{ $orden->presion_aire ?? '' }}</td></tr>
    <tr><td class="k">Pintura utilizada:</td>   <td class="v">{{ $orden->pintura ?? '' }}</td></tr>
    <tr><td class="k">Thinner utilizado:</td>   <td class="v">{{ $orden->thinner ?? '' }}</td></tr>
</table>
</div>

<div class="keep">
<div class="h2">Desechos Generados</div><div class="h2line"></div>
<table class="chklist">
    <tr><th style="width:70%">Aspecto Ambiental</th><th>Cantidad</th></tr>
    @foreach (\App\Models\OrdenTrabajo::listaDesechos() as $d)
        <tr><td>{{ $d }}</td><td>{{ $desechos[$d] ?? '' }}</td></tr>
    @endforeach
</table>
</div>

<div class="keep">
<div class="h2">Seguridad y Salud</div><div class="h2line"></div>
<div style="font-size:12px; line-height:1.9"><b>Uso obligatorio de EPP:</b> &nbsp;
    @foreach (\App\Models\OrdenTrabajo::listaEpp() as $item){{ in_array($item, $epp) ? '☑' : '☐' }} {{ $item }} &nbsp;&nbsp; @endforeach
</div>
</div>

<div class="keep">
<div class="h2">Aprobaciones</div><div class="h2line"></div>
<table class="aprob"><tr>
    <td>
        <div class="frol-top">Elaboró</div>
        <div class="frol-sub">Operador de Pintura</div>
        <div class="fnombre">Nombre: {{ $orden->elaboro ?? '' }}</div>
        <table style="width:100%; margin-top:6px"><tr><td class="firma-cel">&nbsp;</td></tr></table>
        <div class="firma-lbl">Firma</div>
    </td>
    <td>
        <div class="frol-top">Revisó</div>
        <div class="frol-sub">Inspector de Calidad</div>
        <div class="fnombre">Nombre: {{ $orden->reviso ?? '' }}</div>
        <table style="width:100%; margin-top:6px"><tr><td class="firma-cel">&nbsp;</td></tr></table>
        <div class="firma-lbl">Firma</div>
    </td>
    <td>
        <div class="frol-top">Aprobó</div>
        <div class="frol-sub">Supervisor de Producción</div>
        <div class="fnombre">Nombre: {{ $orden->aprobo ?? '' }}</div>
        <table style="width:100%; margin-top:6px"><tr><td class="firma-cel">&nbsp;</td></tr></table>
        <div class="firma-lbl">Firma y Sello</div>
    </td>
</tr></table>
</div>

</body>
</html>
