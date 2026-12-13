<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UlasanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('home');
Route::get('/jelajahi', [EventController::class, 'explore'])->name('events.explore');
Route::redirect('/event-selesai', '/jelajahi?status=selesai')->name('events.finished');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:user')->group(function () {
        Route::get('/ajukan', [EventController::class, 'create'])->name('events.create');
        Route::post('/ajukan', [EventController::class, 'store'])->name('events.store');
        Route::get('/kelola', [EventController::class, 'mine'])->name('events.mine');
        Route::post('/events/{event}/poster', [EventController::class, 'updatePoster'])->name('events.poster');
        Route::post('/events/{event}/daftar', [RegistrationController::class, 'store'])->name('events.register');
        Route::post('/events/{event}/ulasan', [UlasanController::class, 'store'])->name('events.review');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/events/{event}/accept', [AdminController::class, 'accept'])->name('accept');
        Route::post('/events/{event}/decline', [AdminController::class, 'decline'])->name('decline');
    });
});
