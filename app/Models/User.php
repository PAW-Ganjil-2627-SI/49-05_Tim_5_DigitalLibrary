<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Mengecek role pengguna
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    // Relasi dengan data peminjaman
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}