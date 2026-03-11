<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // 👈 Importante añadir esta línea
use App\Models\User; // 👈 Y esta también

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
        // Definimos el permiso 'admin-action'
        // Solo devuelve 'true' si el usuario es supervisor
        Gate::define('admin-action', function (User $user) {
            return $user->role === 'supervisor';
        });
    }
}
