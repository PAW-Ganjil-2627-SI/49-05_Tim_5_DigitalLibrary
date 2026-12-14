<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Area;
use App\Policies\AreaPolicy;
use App\Models\Penerbit;
use App\Policies\PenerbitPolicy;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Gate Modul Pengaduan (Kelompok)
        Gate::define('akses-pengaduan', function (User $user) {
            return $user->hasRole('admin', 'customer');
        });

        Gate::define('kelola-aduan', function (User $user) {
            return $user->hasRole('admin');
        });

        Gate::define('akses-customer', function (User $user) {
            return $user->hasRole('customer');
        });

        // Policy & Gate Modul Fasilitas dan Area (Willbert)
        Gate::policy(Area::class, AreaPolicy::class);

        Gate::define('tambah-area', function (User $user) {
            return $user->hasRole('admin', 'petugas');
        });

        Gate::define('edit-area', function (User $user) {
            return $user->hasRole('admin', 'petugas');
        });

        Gate::define('hapus-area', function (User $user) {
            return $user->hasRole('admin');
        }); 
        // Policy & Gate Modul Penerbit (M. Rizki)
        Gate::policy(Penerbit::class, PenerbitPolicy::class);

        Gate::define('manage-penerbit', function (User $user) {
            return $user->hasRole('admin', 'petugas');
        });
    }
}
