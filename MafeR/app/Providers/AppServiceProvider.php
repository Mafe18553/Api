<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Registrar dependencias de la aplicación aquí cuando sea necesario.
    }

    public function boot(): void
    {
        date_default_timezone_set(config('app.timezone', 'America/Bogota'));
    }
}
