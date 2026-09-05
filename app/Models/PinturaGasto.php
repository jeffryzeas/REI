<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinturaGasto extends Model
{
    protected $table = 'pintura_gastos';
    protected $guarded = [];
    protected $casts = ['fecha' => 'date', 'cubetas' => 'decimal:2'];

    public function pintura()
    {
        return $this->belongsTo(Pintura::class);
    }
}
