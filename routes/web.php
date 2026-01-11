<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\AdminController;

/* PUBLIC */
Route::get('/', [QueueController::class, 'index'])->name('queue.index');
Route::get('/ambil', [QueueController::class, 'formAmbil'])->name('ambil.form');
Route::post('/ambil', [QueueController::class, 'ambil'])->name('ambil');

/* ADMIN AUTH */
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

/* ADMIN DASHBOARD */
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/update-status/{id}', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');

