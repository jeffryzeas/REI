<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class InformeEstanon extends Model
{
    use Auditable;

    protected $table = 'informes_estanones';
    protected $guarded = [];

    protected $casts = [
        'periodo' => 'date',
        'fecha_informe' => 'date',
    ];

    public function lineas()
    {
        return $this->hasMany(InformeEstanonLinea::class, 'informe_estanon_id');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function numeroTexto(): string
    {
        return str_pad((string) $this->numero, 4, '0', STR_PAD_LEFT);
    }
}
