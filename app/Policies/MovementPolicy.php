<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Movement;

class MovementPolicy
{
    // Aprobar movimiento
    public function approve(User $user): bool
    {
        return $user->can('aprobar movimiento');
    }

    // Registrar movimiento
    public function register(User $user, Movement $movement): bool
    {
        // Tiene permiso
        if (!$user->can('registrar movimiento')) {
            return false;
        }

        // Solo su almacén
        return $user->warehouse_id === $movement->warehouse_id;
    }
}