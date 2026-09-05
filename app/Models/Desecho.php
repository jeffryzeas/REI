<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Desecho extends Model
{
    use Auditable;

    protected $table = 'desechos';
    protected $guarded = [];
    protected $casts = ['fecha' => 'date', 'peso' => 'decimal:2'];
}
