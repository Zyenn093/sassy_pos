<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\POSController;
use Illuminate\Support\Facades\Route;

Route::middleware('pos')->prefix('pos')->group(function () {
    Route::get('/', [AdminController::class, 'menu'])->name('pos.index');
    Route::get('/menu', [AdminController::class, 'menu'])->name('pos.menu');
    Route::post('/register/open', [POSController::class, 'openRegister'])->name('pos.register.open');
    Route::post('/register/close', [POSController::class, 'closeRegister'])->name('pos.register.close');
    Route::post('/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
    Route::get('/sales', [POSController::class, 'sales'])->name('pos.sales');
    Route::get('/reports', [POSController::class, 'report'])->name('pos.reports');
});
