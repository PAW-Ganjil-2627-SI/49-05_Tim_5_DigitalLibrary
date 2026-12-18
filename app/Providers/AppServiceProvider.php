<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Hak akses untuk mengelola katalog buku
        Gate::define('kelola-katalog', function (User $user) {
            return $user->hasRole('admin');
        });

        // Hak akses untuk customer
        Gate::define('akses-customer', function (User $user) {
            return $user->hasRole('customer');
        });
    }
}