<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\InnovationController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [PublicPortalController::class, 'home'])->name('home');
Route::get('/katalog', [PublicPortalController::class, 'catalog'])->name('catalog.index');
Route::get('/katalog/{slug}', [PublicPortalController::class, 'detail'])->name('catalog.show');

// Admin Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Protected Admin Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/innovations/{innovation}/status', [InnovationController::class, 'updateStatus'])
        ->name('innovations.status');
    Route::resource('innovations', InnovationController::class);
    Route::resource('news', NewsController::class);
    Route::resource('announcements', AnnouncementController::class)->except(['show']);
    Route::resource('facilities', FacilityController::class)->except(['show']);
});
