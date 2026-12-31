<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Area;
use App\Policies\AreaPolicy;
use App\Models\Penerbit;
use App\Policies\PenerbitPolicy;
use App\Models\Anggota;
use App\Policies\AnggotaPolicy;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Modul Anggota & Kartu (Jek)
        Paginator::useBootstrapFive();
        Gate::policy(Anggota::class, AnggotaPolicy::class);
        Gate::define('kelola-anggota', fn (User $user) => $user->hasRole('admin'));
        Gate::define('kartu-saya', fn (User $user) => $user->hasRole('anggota') && $user->nomor_kartu !== null);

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

        Gate::define('lihat-penerbit', fn (User $user) => $user->hasRole('admin', 'petugas', 'supplier'));
        Gate::define('manage-penerbit', function (User $user) {
            return $user->hasRole('admin', 'petugas');
        });
    }
}
