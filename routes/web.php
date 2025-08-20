<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NewsController;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/news/{slug}', [App\Http\Controllers\NewsController::class, 'show'])->name('news.show');
Route::get('/authors/{username}', [App\Http\Controllers\AuthorController::class, 'show'])->name('author.show');
Route::get('/news/category/{slug}', [App\Http\Controllers\NewsController::class, 'newscategory'])->name('news.category');
Route::get('/search', [NewsController::class, 'search'])->name('news.search');