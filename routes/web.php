<?php

use App\Http\Controllers\AdminTinTucController;
use App\Http\Controllers\TinTucController;
use Illuminate\Support\Facades\Route;

// --- PUBLIC WEBSITE ROUTES (BT1, BT2, BT3, BT4, BT5, BT7, BT8) ---
Route::get('/', [TinTucController::class, 'index'])->name('tin.index');
Route::get('/tin/{id}', [TinTucController::class, 'show'])->name('tin.show');
Route::get('/danh-muc/{id}', [TinTucController::class, 'danhMuc'])->name('tin.danh_muc');

// --- ADMIN MANAGEMENT ROUTES (BT6 - Trang quản trị CRUD) ---
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminTinTucController::class, 'index'])->name('tin.index');
    Route::get('/tin/create', [AdminTinTucController::class, 'create'])->name('tin.create');
    Route::post('/tin', [AdminTinTucController::class, 'store'])->name('tin.store');
    Route::get('/tin/{id}/edit', [AdminTinTucController::class, 'edit'])->name('tin.edit');
    Route::put('/tin/{id}', [AdminTinTucController::class, 'update'])->name('tin.update');
    Route::delete('/tin/{id}', [AdminTinTucController::class, 'destroy'])->name('tin.destroy');
});
