@php $p = $perfil ?? \App\Models\PerfilNegocio::actual(); @endphp
<table class="enc"><tr>
    <td style="width:65%">
        @if(!empty($p->logo) && file_exists(public_path('storage/'.$p->logo)))
            <img src="{{ public_path('storage/'.$p->logo) }}" style="height:34px"><br>
        @endif
        <span class="marca">{{ $p->nombre ?? 'RECICLAJE DE ENVASES INDUSTRIALES' }}<small>RECOLECTAMOS · RECICLAMOS · REUTILIZAMOS</small></span>
    </td>
    <td class="pyme" style="width:35%">
        @if(!empty($p->logo_pyme) && file_exists(public_path('storage/'.$p->logo_pyme)))
            <img src="{{ public_path('storage/'.$p->logo_pyme) }}" style="height:34px"><br>
        @endif
        PYME · ID {{ $p->id_pyme ?? '32442' }}
    </td>
</tr></table>
