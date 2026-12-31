<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    // Boleh mengubah buku INI?
    public function update(User $user, Book $book): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        // Petugas tidak boleh mengubah buku Referensi
        return $user->hasRole('petugas') && $book->kategori !== 'Referensi';
    }

    // Boleh menghapus buku INI?
    public function delete(User $user, Book $book): bool
    {
        return $user->hasRole('admin');
    }
}
