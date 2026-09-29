<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class CargaBloqueItem extends Model
{
    use Auditable;

    protected $table = 'carga_bloque_items';
    protected $guarded = [];

    public function bloque()
    {
        return $this->belongsTo(CargaBloque::class, 'bloque_id');
    }

    public function producto()
    {
        return $this->belongsTo(CargaProducto::class, 'carga_producto_id');
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function getNombreProductoAttribute(): string
    {
        return $this->producto?->nombre ?: ($this->producto_nombre ?: 'Producto eliminado');
    }
}
