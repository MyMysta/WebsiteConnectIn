<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CompetitionController;

// --- HALAMAN PUBLIK ---
Route::get('/', [PostController::class, 'index'])->name('home');

// Rute Lomba
Route::get('/competitions', [CompetitionController::class, 'index']);

// --- AUTHENTICATION (Guest) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- FITUR TERLINDUNGI (Auth Required) ---
Route::middleware('auth')->group(function () {
    
    // Fitur Tambah Postingan
    Route::get('/tambah', [PostController::class, 'create']);
    Route::post('/tambah', [PostController::class, 'store']);

    // Fitur Edit & Hapus Postingan
    Route::get('/edit', [PostController::class, 'edit'])->name('post.edit');
    Route::post('/update', [PostController::class, 'update'])->name('post.update');
    Route::post('/delete', [PostController::class, 'destroy'])->name('post.delete');

    // --- FITUR LOMBA ---
    Route::get('/tambah-lomba', [CompetitionController::class, 'create']);
    Route::post('/tambah-lomba', [CompetitionController::class, 'store']);
    
    // Rute Edit, Update, dan Hapus Lomba
    Route::get('/edit-lomba/{id}', [CompetitionController::class, 'edit']);
    Route::post('/update-lomba/{id}', [CompetitionController::class, 'update']);
    Route::post('/delete-lomba/{id}', [CompetitionController::class, 'destroy']);
    
    // Rute Toggle Lomba Utama (BARU DITAMBAHKAN)
    Route::post('/toggle-featured/{id}', [CompetitionController::class, 'toggleFeatured'])->name('toggle.featured');

    // --- FITUR PROFIL ---
    Route::get('/profile', function () {
        return view('profile.show', ['user' => auth()->user()]);
    })->name('profile.show');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Rute Upgrade ke Pro
    Route::post('/upgrade-pro', [ProfileController::class, 'upgradePro'])->name('upgrade.pro');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});