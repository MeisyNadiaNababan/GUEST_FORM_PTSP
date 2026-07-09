<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\TamuFormController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\TamuController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - PTSP Digital
|--------------------------------------------------------------------------
*/

// ===================== PUBLIC =====================
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::prefix('formulir')->name('formulir.')->group(function () {
    Route::get('/', [TamuFormController::class, 'create'])->name('index');
    Route::post('/', [TamuFormController::class, 'store'])->name('store');
    Route::get('/selesai/{tamu}', [TamuFormController::class, 'selesai'])->name('selesai');
});

// ===================== ADMIN AUTH =====================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ===================== ADMIN (PROTECTED) =====================
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('data-tamu')->name('tamu.')->group(function () {
        Route::get('/', [TamuController::class, 'index'])->name('index');
        Route::post('/{tamu}/toggle-status', [TamuController::class, 'toggleStatus'])->name('toggle_status');
        Route::get('/export-pdf', [TamuController::class, 'exportPdf'])->name('export_pdf');

        // ---- Import Excel ----
        Route::get('/import', [TamuController::class, 'importForm'])->name('import.form');
        Route::post('/import', [TamuController::class, 'import'])->name('import');
        Route::get('/import/template', [TamuController::class, 'downloadTemplate'])->name('template');

        Route::get('/create', [TamuController::class, 'create'])->name('create');
        Route::post('/', [TamuController::class, 'store'])->name('store');

        Route::get('/{tamu}', [TamuController::class, 'show'])->name('show');
        Route::get('/{tamu}/edit', [TamuController::class, 'edit'])->name('edit');
        Route::put('/{tamu}', [TamuController::class, 'update'])->name('update');
        Route::delete('/{tamu}', [TamuController::class, 'destroy'])->name('destroy');
    });
});