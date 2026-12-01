<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [UserController::class, 'showLoginForm'])->name('user.login');
Route::post('/login', [UserController::class, 'login']);
Route::get('/register', [UserController::class, 'showRegisterForm'])->name('user.register');
Route::post('/register', [UserController::class, 'register']);
Route::post('/logout', [UserController::class, 'logout'])->name('user.logout');

Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

Route::get('/admin', function () {
    if (session('admin_session')) {
        return redirect()->route('admin.dashboard');
    }
    return view('admin.login', ['defaultRole' => 'admin']);
})->name('admin.login');

Route::get('/admin/login', fn () => view('admin.login', [
    'defaultRole' => request('role', 'admin'),
]))->name('admin.login.page');

Route::get('/staff', function () {
    if (session('staff_session')) {
        return redirect()->route('staff.dashboard');
    }
    return view('admin.login', ['defaultRole' => 'staff']);
})->name('staff.login');

Route::get('/staff/login', fn () => view('admin.login', ['defaultRole' => 'staff']))->name('staff.login.page');

Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/staff/login', [AdminController::class, 'login'])->name('staff.login.submit');
Route::post('/admin/login/switch', [AdminController::class, 'switchLogin'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout.get');
