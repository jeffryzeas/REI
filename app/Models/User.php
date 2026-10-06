<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'permisos',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'permisos'          => 'array',
            'activo'            => 'boolean',
        ];
    }

    /** Módulos que un admin puede otorgar a un usuario. */
    public const MODULOS = [
        'boletas'      => 'Boletas de Requisición',
        'informes_estanones' => 'Informe de Estañones',
        'ordenes'      => 'Órdenes de Trabajo',
        'despachos'    => 'Registros de Despacho',
        'cargas'       => 'Carga de viajes / tráiler',
        'certificados' => 'Certificados',
        'etiquetas'    => 'Etiquetas',
        'clientes'     => 'Clientes',
        'proveedores'  => 'Proveedores',
        'personal'     => 'Personal',
        'firmas'       => 'Configuración de firmas',
        'transporte'   => 'Transporte',
        'solventes'    => 'Inventario · Solventes',
        'pinturas'     => 'Inventario · Pintura',
        'insumos'      => 'Inventario · Insumos',
        'desechos'     => 'Desechos de envases',
        'pichingas'    => 'Lavado de pichingas',
        'mensajes'     => 'Mensajes / SMS',
        'reportes'     => 'Reportes',
        'resumen'      => 'Resumen del día (SMS)',
        'calculadora'  => 'Calculadora',
        'auditoria'    => 'Auditoría / Bitácora',
    ];

    public function esAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** ¿Tiene permiso para este módulo? El admin puede todo. */
    public function puede(string $modulo): bool
    {
        if ($this->esAdmin()) {
            return true;
        }
        return in_array($modulo, $this->permisos ?? [], true);
    }
}
