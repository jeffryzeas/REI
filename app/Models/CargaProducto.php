<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class CargaProducto extends Model
{
    use Auditable;

    protected $table = 'carga_productos';
    protected $guarded = [];

    public function carga()
    {
        return $this->belongsTo(Carga::class);
    }

    public function items()
    {
        return $this->hasMany(CargaBloqueItem::class, 'carga_producto_id');
    }
}
