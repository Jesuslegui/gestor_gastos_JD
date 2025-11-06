<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Routing\Router;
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
});
route::resource('cuentas', App\Http\Controllers\CuentaController::class)->middleware('auth');
route::resource('transacciones', App\Http\Controllers\TransaccionController::class)->middleware('auth');
route::resource('categorias', App\Http\Controllers\CategoriaController::class)->middleware('auth');
require __DIR__.'/auth.php';
