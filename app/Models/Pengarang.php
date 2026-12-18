<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengarang extends Model
{
    protected $table = 'pengarangs';

    protected $fillable = [
        'nama_pengarang',
    ];

    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class, 'pengarang_id');
    }
}