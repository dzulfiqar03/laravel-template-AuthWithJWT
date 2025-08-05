<?php

use App\Http\Controllers\Scrapping\ScrappingController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/login');
Route::get('/login', [WebAuthController::class, 'index'])->name('login');
Route::post('/loginprocess', [WebAuthController::class, 'store'])->name('login.submit');

Route::get('/register', [WebAuthController::class, 'index'])->name('register');
Route::post('/registerprocess', [WebAuthController::class, 'store'])->name('register.submit');


Route::get('/home', [WebAuthController::class, 'index'])->name('home')->middleware('auth:api');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout.submit')->middleware('auth:api');


Route::get('/scrapping', [ScrappingController::class, 'index'])->name('scraping.form');
Route::post('/run-script', [ScrappingController::class, 'run'])->name('scraping.run');

