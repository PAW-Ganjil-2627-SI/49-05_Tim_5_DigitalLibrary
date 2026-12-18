<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'isbn',
        'tahun_terbit',
        'pengarang_id',
        'kategori_id',
        'deskripsi',
        'cover',
    ];

    // Relasi dengan Pengarang
    public function pengarang(): BelongsTo
    {
        return $this->belongsTo(Pengarang::class, 'pengarang_id');
    }

    // Relasi dengan Kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Relasi dengan Peminjaman
    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}