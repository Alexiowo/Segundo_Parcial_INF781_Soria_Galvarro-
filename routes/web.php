<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD PRODUCTOS
    Route::resource(
        'products',
        ProductController::class
    );

    // APROBAR MOVIMIENTO
    Route::post(
        '/products/{product}/approve',
        [ProductController::class, 'approve']
    )->name('products.approve');
    
    Route::post(
        '/products/{product}/register-movement',
        [ProductController::class, 'registerMovement']
    )->name('products.registerMovement');

    // CRUD ROLES
    Route::resource(
        'roles',
        RoleController::class
    );

});

require __DIR__ . '/auth.php';