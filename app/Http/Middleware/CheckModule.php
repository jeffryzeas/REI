<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckModule
{
    /**
     * Deja pasar solo si el usuario es admin o tiene permiso del módulo.
     * Uso en rutas: ->middleware(CheckModule::class.':clientes')
     */
    public function handle(Request $request, Closure $next, string $modulo)
    {
        $user = $request->user();

        if (! $user || ! $user->activo) {
            abort(403, 'Tu usuario está inactivo. Contactá al administrador.');
        }

        if (! $user->puede($modulo)) {
            abort(403, 'No tenés permiso para el módulo: ' . $modulo);
        }

        return $next($request);
    }
}
