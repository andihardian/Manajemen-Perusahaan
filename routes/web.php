<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

// Redirect root ke login
Route::get('/', fn () => redirect()->route('login'));

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Kelola Pengajuan
        Route::prefix('pengajuan')->name('pengajuan.')->group(function () {
            Route::get('/',                       [AdminController::class, 'indexPengajuan'])->name('index');
            Route::get('/{pengajuan}',            [AdminController::class, 'showPengajuan'])->name('show');
            Route::patch('/{pengajuan}/approve',  [AdminController::class, 'approvePengajuan'])->name('approve');
            Route::patch('/{pengajuan}/reject',   [AdminController::class, 'rejectPengajuan'])->name('reject');
        });

        // Kelola Pegawai
        Route::prefix('pegawai')->name('pegawai.')->group(function () {
            Route::get('/',               [AdminController::class, 'indexPegawai'])->name('index');
            Route::get('/create',         [AdminController::class, 'createPegawai'])->name('create');
            Route::post('/',              [AdminController::class, 'storePegawai'])->name('store');
            Route::get('/{pegawai}/edit', [AdminController::class, 'editPegawai'])->name('edit');
            Route::put('/{pegawai}',      [AdminController::class, 'updatePegawai'])->name('update');
            Route::delete('/{pegawai}',   [AdminController::class, 'destroyPegawai'])->name('destroy');
        });
    });

// Pegawai
Route::prefix('pegawai')
    ->middleware(['auth', 'role:pegawai'])
    ->name('pegawai.')
    ->group(function () {

        Route::get('/dashboard', [PengajuanController::class, 'dashboard'])->name('dashboard');

        Route::get('/pengajuan',                  [PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/create',           [PengajuanController::class, 'create'])->name('pengajuan.create');
        Route::post('/pengajuan',                 [PengajuanController::class, 'store'])->name('pengajuan.store');
        Route::get('/pengajuan/{pengajuan}',      [PengajuanController::class, 'show'])->name('pengajuan.show');
        Route::get('/pengajuan/{pengajuan}/edit', [PengajuanController::class, 'edit'])->name('pengajuan.edit');
        Route::put('/pengajuan/{pengajuan}',      [PengajuanController::class, 'update'])->name('pengajuan.update');
        Route::delete('/pengajuan/{pengajuan}',   [PengajuanController::class, 'destroy'])->name('pengajuan.destroy');
    });