<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DanhMucController;
use App\Http\Controllers\Admin\TinTucAdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TinTucController;
use Illuminate\Support\Facades\Route;

// --- PUBLIC WEBSITE ROUTES ---
Route::get('/', [TinTucController::class, 'index'])->name('tin.index');
Route::get('/tin/{slug}', [TinTucController::class, 'show'])->name('tin.show');
Route::get('/danh-muc/{slug}', [TinTucController::class, 'danhMuc'])->name('tin.danh_muc');

// --- BREEZE DASHBOARD & PROFILE ---
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- ADMIN MANAGEMENT ROUTES (PROTECTED BY AUTH & ROLE) ---
Route::middleware(['auth', 'check_role'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'))->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('tin', TinTucAdminController::class);
    Route::resource('danhmuc', DanhMucController::class);
    Route::post('tin/{tin}/restore', [TinTucAdminController::class, 'restore'])->name('tin.restore');
    Route::delete('tin/{tin}/force', [TinTucAdminController::class, 'forceDelete'])->name('tin.force-delete');
});

require __DIR__.'/auth.php';
