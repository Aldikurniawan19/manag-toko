<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\ToyController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;

/* --- CUSTOMER ROUTES --- */
Route::get('/', [ProductController::class, 'landing'])->name('landing');
Route::get('/katalog', [ProductController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{toy}', [ProductController::class, 'show'])->name('katalog.show'); // Nama rute yang benar
Route::view('/tentang-kami', 'customer.about')->name('about');

/* --- AUTH & REDIRECT --- */
Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');

/* --- ADMIN ROUTES --- */
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::resource('toys', ToyController::class);
});