<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AllRoleMiddleware;
// use App\Http\Middleware\UserRoleMiddleware;
use App\Http\Controllers\PendudukController;
use App\Http\Middleware\AdminRoleMiddleware;
use App\Http\Controllers\Auth\SesiController;
use App\Http\Controllers\EstimasiController;
use App\Http\Controllers\StudyController;

// Rute untuk autentikasi (login, register, logout) tanpa middleware
Route::get('/login', [SesiController::class, 'index'])->name('sign.in');
Route::post('/login', [SesiController::class, 'login'])->name('login');
Route::get('/register', [SesiController::class, 'register'])->name('sign.up');
Route::post('/register', [SesiController::class, 'create'])->name('register');
Route::get('/logout', [SesiController::class, 'logout'])->name('sign.out');

Route::middleware('auth')->group(function () {

    // Group untuk Admin
    Route::middleware(AdminRoleMiddleware::class)->group(function () {
        // User
        Route::get('/user', [UserController::class, 'index'])->name('user.view'); // Halaman User
        Route::get('/add-user', [UserController::class, 'store'])->name('user.store'); // Halaman Tambah User
        Route::post('/add-user', [UserController::class, 'create'])->name('user.create'); // Halaman Tambah User
        Route::get('/edit-user/{id}', [UserController::class, 'edit'])->name('user.edit');
        Route::post('/edit-user/{id}', [UserController::class, 'update'])->name('user.update');
        Route::get('/delete/{id}', [UserController::class, 'destroy'])->name('delete.user');

        // Penduduk
        Route::get('/penduduk', [PendudukController::class, 'index'])->name('penduduk.view'); // Halaman Penduduk

        Route::get('penduduk/add', [PendudukController::class, 'store'])->name('penduduk.store');
        Route::post('penduduk/add', [PendudukController::class, 'create'])->name('penduduk.create');
        Route::get('penduduk/edit/{id}', [PendudukController::class, 'edit'])->name('penduduk.edit');
        Route::post('/penduduk/edit/{id}', [PendudukController::class, 'update'])->name('penduduk.update');
        Route::get('/delete/penduduk/{id}', [PendudukController::class, 'destroy'])->name('delete.penduduk');
        // Route untuk export data
        Route::get('penduduk/export', [PendudukController::class, 'export'])->name('penduduk.export');
        // Route untuk import data
        Route::get('penduduk/import', [PendudukController::class, 'createByExcel'])->name('penduduk.import.view');
        Route::post('penduduk/import', [PendudukController::class, 'import'])->name('penduduk.import');

        // Route::get('/estimasi', [EstimasiController::class, 'index'])->name('estimasi.view'); // Halaman Estimasi
        Route::post('/estimasi', [EstimasiController::class, 'store'])->name('estimasi.create'); // Halaman Estimasi
        Route::get('/reset-estimasi', [EstimasiController::class, 'resetEstimasi'])->name('reset.estimasi');

        // route study
        Route::get('/study', [StudyController::class, 'index'])->name('study.view'); // Halaman Estimasi 
    });

    // Group untuk Admin dan User
    Route::middleware(AllRoleMiddleware::class)->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.view'); // Halaman Admin Utama



        // Route::get('/table', [UserController::class, 'index'])->name('user.table'); // Halaman yang bisa diakses oleh user dan admin
    });
});
