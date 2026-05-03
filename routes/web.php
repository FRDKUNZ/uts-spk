<?php

use App\Http\Controllers\AhpController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class);

Route::get('/dashboard', DashboardController::class)->name('dashboard');

Route::resource('kriteria', KriteriaController::class)->except(['create', 'show', 'edit']);
Route::get('ahp', [AhpController::class, 'index'])->name('ahp.index');
Route::post('ahp', [AhpController::class, 'store'])->name('ahp.store');
Route::resource('alternatif', AlternatifController::class)->except(['create', 'show', 'edit']);
Route::get('penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
Route::post('penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');
Route::get('hasil', [HasilController::class, 'index'])->name('hasil.index');
Route::get('laporan/pdf', [HasilController::class, 'pdf'])->name('laporan.pdf');
