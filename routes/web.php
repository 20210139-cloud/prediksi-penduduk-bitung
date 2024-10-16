<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\SesiController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminRoleMiddleware;
use App\Http\Middleware\AllRoleMiddleware;
use App\Http\Middleware\UserRoleMiddleware;
use Illuminate\Support\Facades\Route;

// Rute untuk autentikasi (login, register, logout) tanpa middleware
Route::get('/login', [SesiController::class, 'index'])->name('sign.in');
Route::post('/login', [SesiController::class, 'login'])->name('login');
Route::get('/register', [SesiController::class, 'register'])->name('sign.up');
Route::post('/register', [SesiController::class, 'create'])->name('register');
Route::get('/logout', [SesiController::class, 'logout'])->name('sign.out');

Route::middleware('auth')->group(function () {
    
    // Group untuk Admin
    Route::middleware(AdminRoleMiddleware::class)->group(function () {
        
        Route::get('/user', [UserController::class, 'index'])->name('user.view'); // Halaman User
        Route::get('/search', [UserController::class, 'search'])->name('search'); // Pencarian User

        Route::get('/add-user', [UserController::class, 'store'])->name('user.store'); // Halaman Tambah User
        Route::post('/add-user', [UserController::class, 'create'])->name('user.create'); // Halaman Tambah User
        Route::get('/edit-user/{id}', [UserController::class, 'edit'])->name('user.edit');
        Route::post('/edit-user/{id}', [UserController::class, 'update'])->name('user.update');
        Route::get('/delete/{id}', [UserController::class, 'destroy'])->name('delete.user');
    });
    
    // Group untuk Admin dan User
    Route::middleware(AllRoleMiddleware::class)->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.view'); // Halaman Admin Utama

        Route::get('/table', [UserController::class, 'index'])->name('user.table'); // Halaman yang bisa diakses oleh user dan admin
    });

});