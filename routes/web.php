<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SalesPageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SalesPageController::class, 'index'])->name('dashboard');
    Route::get('/generate', [SalesPageController::class, 'create'])->name('generate.form');
    Route::post('/generate', [SalesPageController::class, 'generate'])->name('generate');
    Route::get('/pages/{id}', [SalesPageController::class, 'show'])->name('pages.show');
    Route::get('/pages/{id}/preview', [SalesPageController::class, 'preview'])->name('pages.preview');
    Route::delete('/pages/{id}', [SalesPageController::class, 'destroy'])->name('pages.destroy');
    Route::get('/pages/{id}/export', [SalesPageController::class, 'export'])->name('pages.export');
    Route::post('/pages/{id}/regenerate', [SalesPageController::class, 'regenerate'])->name('pages.regenerate');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});