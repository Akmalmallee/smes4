<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', [LoginController::class, 'loginBackend'])
    ->name('login');
Route::post('login', [LoginController::class, 'authenticateBackend'])
    ->name('login.authenticate');

Route::get('backend/login', [LoginController::class, 'loginBackend'])
    ->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])
    ->name('backend.login.authenticate');

Route::middleware('auth')->group(function () {
    Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])
        ->name('backend.beranda');
    Route::post('backend/logout', [LoginController::class, 'logoutBackend'])
        ->name('backend.logout');
});