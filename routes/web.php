<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\StatsController; 

Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/competitions', [CompetitionController::class, 'index'])->name('competitions.index');

// Rute Statistik (Bisa diakses publik)
Route::get('/statistik', [StatsController::class, 'index'])->name('stats.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/tambah', [PostController::class, 'create'])->name('post.create');
    Route::post('/tambah', [PostController::class, 'store']);
    Route::get('/edit', [PostController::class, 'edit'])->name('post.edit');
    Route::post('/update', [PostController::class, 'update'])->name('post.update');
    Route::post('/delete', [PostController::class, 'destroy'])->name('post.delete');

    Route::get('/tambah-lomba', [CompetitionController::class, 'create'])->name('lomba.create');
    Route::post('/tambah-lomba', [CompetitionController::class, 'store']);
    Route::get('/edit-lomba/{id}', [CompetitionController::class, 'edit'])->name('lomba.edit');
    Route::post('/update-lomba/{id}', [CompetitionController::class, 'update'])->name('lomba.update');
    Route::post('/delete-lomba/{id}', [CompetitionController::class, 'destroy'])->name('lomba.delete');
    Route::post('/toggle-featured/{id}', [CompetitionController::class, 'toggleFeatured'])->name('toggle.featured');

    // FITUR PROFIL (Diubah menjadi PUT agar sinkron dengan form)
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
    // Rute untuk memproses upgrade
    Route::post('/upgrade-pro', [ProfileController::class, 'upgradePro'])->name('upgrade.pro');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});