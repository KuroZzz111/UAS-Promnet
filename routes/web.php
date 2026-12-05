<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TugasController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');

Route::get('/katalog-tugas', [HomeController::class, 'katalogTugas'])->name('user.katalog-tugas');

// ===== POV ADMIN ===== //
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->
name('admin.dashboard');

Route::get('/admin/data-tugas', [TugasController::class, 'index'])->name('admin.data-
tugas');
