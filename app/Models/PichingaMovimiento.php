<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class PichingaMovimiento extends Model
{
    use Auditable;

    protected $table = 'pichinga_movimientos';
    protected $guarded = [];
    protected $casts = ['fecha' => 'date', 'cuenta' => 'boolean'];

    public static function tiposConocidos()
    {
        return static::query()->select('tipo')->distinct()->orderBy('tipo')->pluck('tipo');
    }
}
