<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class Carga extends Model
{
    use Auditable;

    protected $guarded = [];

    protected $casts = [
        'fecha' => 'date',
        'finalizado_at' => 'datetime',
        'restaurado_at' => 'datetime',
    ];

    public function productos()
    {
        return $this->hasMany(CargaProducto::class)->orderBy('nombre');
    }

    public function bloques()
    {
        return $this->hasMany(CargaBloque::class)->orderBy('numero');
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function finalizador()
    {
        return $this->belongsTo(User::class, 'finalizado_por');
    }

    public function restaurador()
    {
        return $this->belongsTo(User::class, 'restaurado_por');
    }

    public function estaFinalizada(): bool
    {
        return $this->estado === 'finalizada';
    }

    /** Productos cargados, incluyendo productos borrados del catálogo pero conservados en auditoría. */
    public function resumenProductos()
    {
        return CargaBloqueItem::query()
            ->join('carga_bloques', 'carga_bloques.id', '=', 'carga_bloque_items.bloque_id')
            ->leftJoin('carga_productos', 'carga_productos.id', '=', 'carga_bloque_items.carga_producto_id')
            ->where('carga_bloques.carga_id', $this->id)
            ->selectRaw("COALESCE(carga_productos.nombre, carga_bloque_items.producto_nombre, 'Producto eliminado') AS nombre")
            ->selectRaw('MAX(carga_productos.descripcion) AS descripcion')
            ->selectRaw('SUM(carga_bloque_items.cantidad) AS cantidad_total')
            ->groupByRaw("COALESCE(carga_productos.nombre, carga_bloque_items.producto_nombre, 'Producto eliminado')")
            ->havingRaw('SUM(carga_bloque_items.cantidad) > 0')
            ->orderBy('nombre')
            ->get();
    }

    public function totalUnidades(): int
    {
        return (int) CargaBloqueItem::query()
            ->whereHas('bloque', fn ($q) => $q->where('carga_id', $this->id))
            ->sum('cantidad');
    }

    public function smsProductos(): string
    {
        $resumen = $this->resumenProductos();

        $lineas = [
            'CARGA ' . ($this->estaFinalizada() ? 'FINALIZADA' : 'EN PROCESO'),
            $this->titulo,
            'Código: ' . ($this->codigo ?: '—'),
            'Fecha: ' . optional($this->fecha)->format('d/m/Y'),
            '',
            'PRODUCTOS CARGADOS',
        ];

        foreach ($resumen as $producto) {
            $lineas[] = '--------------------';
            $lineas[] = ((int) $producto->cantidad_total) . ' ' . $producto->nombre;
        }

        if ($resumen->isEmpty()) {
            $lineas[] = 'Sin productos registrados.';
        }

        return implode("\n", $lineas);
    }
}
