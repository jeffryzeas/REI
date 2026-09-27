<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfilNegocio extends Model
{
    protected $table = 'perfil_negocio';
    protected $guarded = [];

    /** Devuelve el perfil (único) o uno con valores por defecto. */
    public static function actual(): self
    {
        return static::first() ?? new static([
            'nombre'           => 'RECICLAJE DE ENVASES INDUSTRIALES',
            'id_pyme'          => '32442',
            'frase_pdf'        => 'Garantizamos trazabilidad en todos nuestros procesos así protegemos la salud y el ambiente',
            'color_primario'   => '#0B3C74',
            'color_secundario' => '#c9971f',
        ]);
    }
}
