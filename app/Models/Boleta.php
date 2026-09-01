<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Boleta extends Model
{
    use Auditable;

    protected $guarded = [];

    protected $casts = [
        'fecha'    => 'date',
        'detalles' => 'array',
    ];

    /** Los 15 tipos de envase que aparecen en la boleta física. */
    public static function tiposEnvase(): array
    {
        return [
            'Estañones de Metal Primera',
            'Estañones de Metal Segunda',
            'Estañones de Metal Abiertos',
            'Estañones de Plástico Primera',
            'Estañones de Plástico Segunda',
            'Estañones de Plástico 45gls Abiertos c/tapa',
            'Estañones de Plástico 55gls Abiertos c/tapa',
            'Pichingas 5 gl',
            'Pichingas 30 gl',
            'Pichingas 50 gl',
            'Pichingas 60 gl',
            'Tanquetas Primera',
            'Tanquetas Segunda',
            'Tanquetas Tercera',
            'Cubetas',
        ];
    }

    /** Genera el siguiente número correlativo, ej. 0477. */
    public static function siguienteNumero(): string
    {
        $ultimo = static::orderByDesc('id')->value('numero');
        $n = $ultimo ? ((int) $ultimo) + 1 : 1;
        return str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
