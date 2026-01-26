<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Page;
use App\Models\Setting; // <-- IMPORTAR MODELO

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Definir explícitamente la ruta pública si usas public_html
        $this->app->usePublicPath($this->app->basePath('public'));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Forzar HTTPS en Producción (IMPORTANTE)
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // 2. Configuración de Vite para Build
        $this->app->afterResolving(Vite::class, function ($vite) {
            $vite->useBuildDirectory('build');
        });

        // 3. INYECTAR PÁGINAS Y AJUSTES GLOBALMENTE
        // Verificamos si las tablas existen para no romper comandos de artisan
        try {
            if (Schema::hasTable('pages')) {
                View::share('pages', Page::all());
            }

            // <-- NUEVO BLOQUE: Compartir ajustes con todas las vistas
            if (Schema::hasTable('settings')) {
                View::share('settings', Setting::all()->pluck('value', 'key'));
            }
        } catch (\Exception $e) {
            // Silenciar error si la BD no conecta aún
        }
    }
}