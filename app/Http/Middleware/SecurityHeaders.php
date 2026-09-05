<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    /**
     * Agrega cabeceras de seguridad a todas las respuestas.
     * Ayuda contra clickjacking, sniffing de contenido y fuga de datos.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Evita que otro sitio meta tu sistema en un iframe (clickjacking).
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        // Evita que el navegador "adivine" tipos de archivo (sniffing).
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        // No filtrar la URL completa a sitios externos.
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        // Limita APIs sensibles del navegador.
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
        // Oculta la tecnología del servidor.
        $response->headers->remove('X-Powered-By');

        return $response;
    }
}
