<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DisasterController;
use App\Http\Controllers\RegisterController;
use App\Http\Middleware\Role;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\AdminDisasterController;
use App\Http\Controllers\ManagementController;

Route::get('/', [DisasterController::class, 'home']);
Route::get('/info', [DisasterController::class, 'index']);
Route::get('/lapor', [DisasterController::class, 'create']);
Route::post('/lapor', [DisasterController::class, 'store'])->middleware('throttle:5,1');

Route::get('/login', [AuthController::class, 'form'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:5,1']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::get('/daftar', [RegisterController::class, 'form'])->middleware('guest');
Route::post('/daftar', [RegisterController::class, 'store'])->middleware(['guest', 'throttle:5,1']);

Route::get('/relawan', fn () => view('relawan', [
    'volunteer' => \App\Models\Volunteer::where('user_id', auth()->id())->first(),
]))->middleware(['auth', Role::class.':Relawan']);

Route::get('/dashboard', [ManagementController::class, 'dashboard'])
    ->middleware(['auth', Role::class.':Admin,Petugas']);

Route::prefix('management')->group(function () {
    Route::middleware(['auth', Role::class.':Admin'])->group(function () {
        Route::patch('/donations/{id}', [ManagementController::class, 'verifyDonation']);
        Route::patch('/volunteers/{id}', [ManagementController::class, 'volunteerStatus']);
        Route::post('/inventory', [ManagementController::class, 'inventoryStore']);
    });
    Route::get('/volunteers', [ManagementController::class, 'volunteers'])
        ->middleware(['auth', Role::class.':Admin,Petugas']);
    Route::post('/distributions', [ManagementController::class, 'distributionStore'])
        ->middleware(['auth', Role::class.':Admin,Petugas']);
});

Route::middleware(['auth', Role::class.':Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('bencana', AdminDisasterController::class)->except(['show'])->parameters(['bencana' => 'disaster']);
});
Route::post('/disasters/{disaster}/verify', [DisasterController::class, 'verify'])
    ->middleware(['auth', Role::class.':Admin']);
    Route::view('/donasi', 'donasi');

Route::get('/donasi', [DonasiController::class, 'index']);
Route::post('/donasi', [DonasiController::class, 'store'])->middleware('throttle:5,1');
