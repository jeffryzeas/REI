<!DOCTYPE html><html><head><meta charset="utf-8">
@php
    $perfil = $perfil ?? \App\Models\PerfilNegocio::actual(); $azul = $perfil->color_primario ?: '#0B3C74';
    $entradas = collect($historial)->where('cuenta', true)->where('movimiento','lavada')->sum('cantidad');
    $salidas = collect($historial)->where('cuenta', true)->where('movimiento','salida')->sum('cantidad');
@endphp
<style>body{font-family:dejavusans,sans-serif;color:#111;font-size:10px}h1{color:{{ $azul }};font-size:17px;margin:0}.sub{color:#555;font-size:10px;margin-top:3px}.rule{border-bottom:2px solid {{ $azul }};margin:8px 0 10px}h2{color:{{ $azul }};font-size:12px;margin:14px 0 5px}.cards{width:100%;margin-bottom:10px}.card{border:1px solid #dbe5f1;padding:7px;background:#f8fafc}.label{font-size:9px;color:#667}.value{font-size:13px;font-weight:bold;color:{{ $azul }}}table{width:100%;border-collapse:collapse}th{background:#eef3fb;color:{{ $azul }};text-align:left;padding:5px;border:1px solid #cfe0f3;font-size:9px}td{padding:5px;border:1px solid #e5e5e5;font-size:9px}.der{text-align:right}.cen{text-align:center}.foot{margin-top:10px;color:#666;font-size:9px}</style></head><body>
<h1>Historial de Pichingas</h1>
<div class="sub">Rango: {{ \Illuminate\Support\Carbon::parse($desde)->format('d/m/Y') }} al {{ \Illuminate\Support\Carbon::parse($hasta)->format('d/m/Y') }} · {{ $perfil->nombre ?? 'REI' }}</div>
<div class="sub">Movimiento: {{ $histMovimiento==='todos'?'todos':($histMovimiento==='lavada'?'entradas':'salidas') }}{{ $histTipo ? ' · Tipo: '.$histTipo : '' }}{{ $histResponsable ? ' · Responsable: '.$histResponsable : '' }} · Clase: {{ $histCuenta }}</div><div class="rule"></div>
<table class="cards"><tr><td class="card"><div class="label">Entradas de inventario en rango</div><div class="value">{{ (int)$entradas }}</div></td><td class="card"><div class="label">Salidas de inventario en rango</div><div class="value">{{ (int)$salidas }}</div></td><td class="card"><div class="label">Movimientos mostrados</div><div class="value">{{ count($historial) }}</div></td></tr></table>
<h2>Movimientos</h2><table><tr><th>Fecha</th><th>Tipo</th><th>Clase</th><th>Movimiento</th><th class="der">Cantidad</th><th>Responsable</th><th>Nota</th></tr>
@forelse($historial as $m)<tr><td>{{ optional($m->fecha)->format('d/m/Y') }}</td><td>{{ $m->tipo }}</td><td>{{ $m->cuenta ? 'Inventario' : 'Simple' }}</td><td>{{ $m->movimiento==='lavada'?'Entrada':'Salida' }}</td><td class="der">{{ (int)$m->cantidad }}</td><td>{{ $m->responsable ?? '—' }}</td><td>{{ $m->nota ?? '—' }}</td></tr>@empty<tr><td colspan="7" class="cen" style="color:#999">Sin movimientos para los filtros seleccionados.</td></tr>@endforelse
</table>
<h2>Inventario actual</h2><table><tr><th>Tipo</th><th class="der">Disponible</th></tr>@forelse($inventario as $i)<tr><td>{{ $i->tipo }}</td><td class="der">{{ (int)$i->disponible }}</td></tr>@empty<tr><td colspan="2" class="cen" style="color:#999">Sin inventario.</td></tr>@endforelse</table>
<div class="foot">Generado: {{ now()->format('d/m/Y H:i') }} · Las salidas se validan contra el inventario disponible.</div></body></html>
