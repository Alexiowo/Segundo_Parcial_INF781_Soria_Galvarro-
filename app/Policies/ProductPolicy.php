<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{

    public function approve(
        User $user,
        Product $product
    ): bool {

        return $user->hasRole('admin')
            ||
            $user->can('aprobar movimiento');
    }
}