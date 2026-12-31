<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'buku';

    public $timestamps = false;

    protected $fillable = [
        'judul',
        'isbn',
        'tahun_terbit',
        'pengarang',
        'kategori',
    ];
}