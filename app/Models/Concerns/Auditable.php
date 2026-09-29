<?php

namespace App\Models\Concerns;

use App\Models\Auditoria;

/**
 * Registra automáticamente en la bitácora (auditoría) cada vez que un
 * registro se crea, actualiza o elimina.
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(fn ($m) => self::registrarAuditoria('creó', $m));
        static::updated(fn ($m) => self::registrarAuditoria('actualizó', $m));
        static::deleted(fn ($m) => self::registrarAuditoria('eliminó', $m));
    }

    protected static function registrarAuditoria(string $accion, $modelo): void
    {
        try {
            Auditoria::create([
                'user_id'    => auth()->id(),
                'usuario'    => auth()->user()->username ?? (auth()->user()->name ?? 'sistema'),
                'accion'     => $accion,
                'modulo'     => class_basename($modelo),
                'referencia' => $modelo->numero
                    ?? $modelo->codigo
                    ?? $modelo->consecutivo
                    ?? $modelo->numero_lote
                    ?? $modelo->nombre
                    ?? (string) $modelo->id,
                'ip'         => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            // Nunca romper la app por un fallo de bitácora.
        }
    }
}
