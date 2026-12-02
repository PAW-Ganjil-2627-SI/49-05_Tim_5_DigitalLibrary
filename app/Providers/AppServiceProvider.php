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
        Gate::define('manage-penerbit', fn (User $user) => $user->hasRole('admin'));
        Gate::define('access-supplier', fn (User $user) => $user->hasRole('supplier') || $user->hasRole('suplier'));
    }
}