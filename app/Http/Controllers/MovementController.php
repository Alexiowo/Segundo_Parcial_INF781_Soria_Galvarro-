<?php

namespace App\Http\Controllers;

use App\Models\Movement;

class MovementController extends Controller
{
    public function approve(Movement $movement)
    {
        // Verifica policy
        $this->authorize('approve', $movement);

        $movement->approved = true;

        $movement->save();

        return "Movimiento aprobado";
    }
}  