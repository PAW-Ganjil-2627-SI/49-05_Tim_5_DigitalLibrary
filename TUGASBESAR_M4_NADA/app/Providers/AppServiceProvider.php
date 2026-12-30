<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Gate: hanya admin yang boleh melihat data pengguna
        Gate::define('lihat-pengguna', fn (User $user) => $user->hasRole('admin'));
    }
}
