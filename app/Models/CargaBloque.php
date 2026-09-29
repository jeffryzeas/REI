<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class CargaBloque extends Model
{
    use Auditable;

    protected $table = 'carga_bloques';
    protected $guarded = [];

    public function carga()
    {
        return $this->belongsTo(Carga::class);
    }

    public function items()
    {
        return $this->hasMany(CargaBloqueItem::class, 'bloque_id')->orderBy('id');
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function getTituloAttribute(): string
    {
        return 'Bloque de Estiba ' . str_pad((string) $this->numero, 2, '0', STR_PAD_LEFT);
    }
}
