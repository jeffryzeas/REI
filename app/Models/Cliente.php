<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use Auditable;

    protected $guarded = [];
    protected $casts = ['activo' => 'boolean'];
}
