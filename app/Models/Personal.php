<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Personal extends Model
{
    use Auditable;

    protected $table = 'personal';
    protected $guarded = [];
    protected $casts = ['activo' => 'boolean'];

    public static function puestos(): array
    {
        return [
            'operario'   => 'Operario',
            'operador'   => 'Operador de Pintura',
            'inspector'  => 'Inspector de Calidad',
            'supervisor' => 'Supervisor de Producción',
            'chofer'     => 'Chofer',
            'gerente'    => 'Gerente General',
            'receptor'   => 'Receptor de Cliente',
        ];
    }
}
