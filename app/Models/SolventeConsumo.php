<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolventeConsumo extends Model
{
    protected $table = 'solvente_consumos';
    protected $guarded = [];
    protected $casts = ['fecha' => 'date', 'galones' => 'decimal:2', 'uso_vario' => 'boolean'];

    public function solvente()
    {
        return $this->belongsTo(Solvente::class);
    }
}
