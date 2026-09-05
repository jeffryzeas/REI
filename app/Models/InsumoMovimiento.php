<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsumoMovimiento extends Model
{
    protected $table = 'insumo_movimientos';
    protected $guarded = [];
    protected $casts = ['fecha' => 'date', 'cantidad' => 'decimal:2'];

    public function insumo()
    {
        return $this->belongsTo(Insumo::class);
    }
}
