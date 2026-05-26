<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', [PortfolioController::class, 'index'])->name('home');

// Guest authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated administration routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/product/save', [AdminController::class, 'saveProduct'])->name('admin.product.save');
    Route::post('/admin/product/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.product.delete');
    Route::post('/admin/project/save', [AdminController::class, 'saveProject'])->name('admin.project.save');
    Route::post('/admin/project/delete/{id}', [AdminController::class, 'deleteProject'])->name('admin.project.delete');
    Route::post('/admin/profile/save', [AdminController::class, 'saveProfile'])->name('admin.profile.save');
    Route::post('/admin/account/save', [AdminController::class, 'saveAccount'])->name('admin.account.save');
    Route::post('/admin/database/reset', [AdminController::class, 'resetDatabase'])->name('admin.database.reset');
});
