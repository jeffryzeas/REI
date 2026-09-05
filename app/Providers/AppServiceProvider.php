<?php

namespace App\Providers;

use App\Models\PerfilNegocio;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Zona horaria de Costa Rica (no la del servidor).
        date_default_timezone_set('America/Costa_Rica');
        config(['app.timezone' => 'America/Costa_Rica']);
    }

    public function boot(): void
    {
        // Fechas y meses en español (para "Martes 01 de Septiembre, 2026").
        \Carbon\Carbon::setLocale('es');
        \Illuminate\Support\Carbon::setLocale('es');
        app()->setLocale('es');

        // Seguridad: cabeceras de protección en todas las páginas web.
        \Illuminate\Support\Facades\Route::pushMiddlewareToGroup('web', \App\Http\Middleware\SecurityHeaders::class);

        // En producción, forzar HTTPS en los enlaces generados.
        if (app()->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Comparte el perfil del negocio con TODAS las vistas (web y PDF).
        try {
            $perfil = Schema::hasTable('perfil_negocio')
                ? PerfilNegocio::actual()
                : new PerfilNegocio();
        } catch (\Throwable $e) {
            $perfil = new PerfilNegocio();
        }
        View::share('perfil', $perfil);
    }
}
