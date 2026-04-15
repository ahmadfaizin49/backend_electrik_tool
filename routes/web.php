<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PuilController;
use App\Http\Controllers\SopController;
use Illuminate\Support\Facades\Route;

// ─── Auth (Guest only) ───────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Protected routes ────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('/profile',          [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // SOP Elektrik
    Route::get('/sop',              [SopController::class, 'index'])->name('sop.index');
    Route::get('/sop/create',       [SopController::class, 'create'])->name('sop.create');
    Route::post('/sop',             [SopController::class, 'store'])->name('sop.store');
    Route::get('/sop/{id}/edit',    [SopController::class, 'edit'])->name('sop.edit');
    Route::put('/sop/{id}',         [SopController::class, 'update'])->name('sop.update');
    Route::delete('/sop/{id}',      [SopController::class, 'destroy'])->name('sop.destroy');

    // Standar PUIL
    Route::get('/puil',              [PuilController::class, 'index'])->name('puil.index');
    Route::get('/puil/create',       [PuilController::class, 'create'])->name('puil.create');
    Route::post('/puil',             [PuilController::class, 'store'])->name('puil.store');
    Route::get('/puil/{id}/edit',    [PuilController::class, 'edit'])->name('puil.edit');
    Route::put('/puil/{id}',         [PuilController::class, 'update'])->name('puil.update');
    Route::delete('/puil/{id}',      [PuilController::class, 'destroy'])->name('puil.destroy');

    // Instruksi Manager
    Route::get('/manager',              [ManagerController::class, 'index'])->name('manager.index');
    Route::get('/manager/create',       [ManagerController::class, 'create'])->name('manager.create');
    Route::post('/manager',             [ManagerController::class, 'store'])->name('manager.store');
    Route::get('/manager/{id}/edit',    [ManagerController::class, 'edit'])->name('manager.edit');
    Route::put('/manager/{id}',         [ManagerController::class, 'update'])->name('manager.update');
    Route::delete('/manager/{id}',      [ManagerController::class, 'destroy'])->name('manager.destroy');
}); // end middleware('auth')

// ─── Public file serving (tanpa login, untuk akses dari Flutter) ─────────────
Route::get('/files/{path}', [FileController::class, 'show'])
    ->where('path', '.*')
    ->name('file.show');
