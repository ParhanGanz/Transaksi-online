<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SupplierController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth'])->group(function () {
    Route::resource('categories', CategoryController::class);
});
Route::middleware(['auth'])->group(function () {
    Route::resource('products', ProductController::class);
});
Route::middleware(['auth'])->group(function () {
    // Route PDF harus didefinisikan SEBELUM resource, biar ga ketabrak "show"
    Route::get('transactions/{transaction}/pdf', [TransactionController::class, 'pdf'])
        ->name('transactions.pdf');

    Route::resource('transactions', TransactionController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);
});
Route::resource('suppliers', SupplierController::class);
require __DIR__.'/auth.php';
