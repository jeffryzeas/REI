<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use Auditable;

    protected $guarded = [];
    protected $casts = ['activo' => 'boolean'];

    public function contactos()
    {
        return $this->hasMany(ClienteContacto::class)->orderByDesc('es_principal')->orderBy('nombre');
    }

    public function receptores()
    {
        return $this->hasMany(ClienteContacto::class)
            ->where('activo', true)
            ->where('puede_recibir', true)
            ->orderByDesc('es_principal')
            ->orderBy('nombre');
    }
}
