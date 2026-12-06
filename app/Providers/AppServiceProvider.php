<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Los enlaces firmados (verificación de correo) deben usar https en producción
        if (app()->isProduction()) {
            URL::forceHttps();
        }

        Password::defaults(function () {
            $regla = Password::min(10)->letters()->mixedCase()->numbers();

            // La consulta de filtraciones requiere internet; solo en producción
            return app()->isProduction() ? $regla->uncompromised() : $regla;
        });
    }
}