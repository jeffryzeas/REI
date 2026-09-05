<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PichingaTipo extends Model
{
    protected $table = 'pichinga_tipos';
    protected $guarded = [];
    protected $casts = ['activo' => 'boolean'];
}
