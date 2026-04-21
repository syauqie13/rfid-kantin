<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\PosKasir;
use App\Http\Controllers\StudentController;

// Halaman Mahasiswa
Route::get('/student', [StudentController::class, 'dashboard']);
Route::post('/student/topup-token', [StudentController::class, 'generateToken']);

// Route langsung ke komponen Livewire POS Kasir
Route::get('/', PosKasir::class);