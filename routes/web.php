<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RecommendedAnimeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------
// Halaman pengguna
// ---------------------------------------------------------------
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/explore', [AnimeController::class, 'index'])->name('anime.index');
Route::get('/search', [AnimeController::class, 'search'])->name('anime.search');
Route::get('/anime/{id}', [AnimeController::class, 'show'])
    ->whereNumber('id')
    ->name('anime.show');

// Login, register, logout ditangani Laravel Fortify (lihat FortifyServiceProvider)

// Favorites (wajib login)
Route::middleware('auth')->prefix('favorites')->name('favorites.')->group(function () {
    Route::get('/', [FavoriteController::class, 'index'])->name('index');
    Route::post('/{id}', [FavoriteController::class, 'store'])->whereNumber('id')->name('store');
    Route::delete('/{id}', [FavoriteController::class, 'destroy'])->whereNumber('id')->name('destroy');
});

// ---------------------------------------------------------------
// Admin
// ---------------------------------------------------------------
Route::get('/admin/login', fn () => view('auth.admin-login'))
    ->middleware('guest')
    ->name('admin.login');

// Lapis pertama: wajib login ('auth') dan berrole admin ('role:admin').
// Lapis kedua: tiap grup dibatasi permission Spatie yang sesuai.
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminDashboardController::class, 'index'])
        ->middleware('permission:access admin dashboard')
        ->name('dashboard');

    // Anime rekomendasi (CRUD). Rute pencarian Kitsu ditaruh sebelum resource.
    Route::middleware('permission:manage recommended anime')->group(function () {
        Route::get('recommended/search-kitsu', [RecommendedAnimeController::class, 'searchKitsu'])
            ->name('recommended.search');

        Route::resource('recommended', RecommendedAnimeController::class)
            ->except('show')
            ->parameters(['recommended' => 'recommended']);
    });

    // Kategori (CRUD)
    Route::middleware('permission:manage categories')->group(function () {
        Route::resource('categories', CategoryController::class)->except('show');
    });

    // Pengguna: lihat daftar dan ubah role
    Route::get('users', [UserController::class, 'index'])
        ->middleware('permission:view users')
        ->name('users.index');

    Route::patch('users/{user}/role', [UserController::class, 'updateRole'])
        ->middleware('permission:manage roles')
        ->name('users.role');
});
