<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\ProyekController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/proyek', [ProyekController::class, 'index'])->name('proyek.index');
Route::get('/proyek/{proyek}', [ProyekController::class, 'show'])->name('proyek.show');
Route::get('/peta', PetaController::class)->name('peta');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/lapor', [LaporanController::class, 'create'])->name('laporan.create');
Route::post('/lapor', [LaporanController::class, 'store'])->middleware('throttle:5,1')->name('laporan.store');
Route::get('/lacak', [LaporanController::class, 'lacak'])->name('laporan.lacak');

Route::view('/metodologi', 'metodologi')->name('metodologi');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/masuk', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/masuk', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('login.post');

    Route::middleware(AdminOnly::class)->group(function () {
        Route::post('/keluar', [AdminController::class, 'logout'])->name('logout');
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
        Route::patch('/laporan/{laporan}', [AdminController::class, 'laporanUpdate'])->name('laporan.update');
        Route::get('/proyek/{proyek}', [AdminController::class, 'proyek'])->name('proyek');
        Route::post('/proyek/{proyek}/dokumen', [AdminController::class, 'dokumenStore'])->name('dokumen.store');
        Route::post('/proyek/{proyek}/termin', [AdminController::class, 'terminStore'])->name('termin.store');
        Route::post('/proyek/{proyek}/maju', [AdminController::class, 'tahapMaju'])->name('tahap.maju');
    });
});
