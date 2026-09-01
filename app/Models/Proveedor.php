<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use Auditable;

    protected $table = 'proveedores';
    protected $guarded = [];
    protected $casts = ['activo' => 'boolean'];

    public static function tipos(): array
    {
        return ['metal' => 'Metal', 'plastico' => 'Plástico', 'mixto' => 'Mixto'];
    }
}
