<?php

namespace App\Policies;

use App\Models\Penerbit;
use App\Models\User;

class PenerbitPolicy
{
    public function update(User $user, Penerbit $penerbit): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Penerbit $penerbit): bool
    {
        return $user->hasRole('admin');
    }
}