<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;

Route::middleware([
    'auth:sanctum',
    'permission:ver productos'
])->get('/products', function () {

    return Product::all();

});

Route::middleware(['auth:sanctum'])->group(function () {

    Route::post(
        '/deliveries/{id}/confirm',
        function ($id) {

            if (!auth()->user()->can('confirmar entrega')) {

                abort(403);

            }

            return response()->json([
                'message' => 'Entrega confirmada'
            ]);

        }
    );

});

