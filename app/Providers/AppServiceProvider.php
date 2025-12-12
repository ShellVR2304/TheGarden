<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Limita el tamaño de los índices para evitar el error 1071 en MySQL antiguos
        Schema::defaultStringLength(191);

        // Mantiene la paginación con Bootstrap
        Paginator::useBootstrap();
    }
}
