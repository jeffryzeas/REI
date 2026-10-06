<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class PinturaEntrada extends Model
{
    use Auditable;

    protected $table = 'pintura_entradas';
    protected $guarded = [];
    protected $casts = ['fecha' => 'date', 'cubetas' => 'decimal:2'];

    public function pintura()
    {
        return $this->belongsTo(Pintura::class);
    }
}
