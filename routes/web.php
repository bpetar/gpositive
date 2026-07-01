<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/texts', [HomeController::class, 'texts'])->name('texts');
Route::get('/programs', [HomeController::class, 'programs'])->name('programs');
Route::get('/aboutus', [HomeController::class, 'aboutus'])->name('aboutus');

Route::resource('articles', ArticleController::class)
    ->middlewareFor(['index', 'create', 'store', 'edit', 'update', 'destroy'], 'auth');

Route::post('upload/image', [UploadController::class, 'store'])
    ->middleware('auth')
    ->name('upload.image');
