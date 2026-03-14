<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BookReserveController;
use App\Http\Controllers\BookReviewController;


use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ContactController;

Auth::routes();

Route::get('/', [WelcomeController::class, 'index']);
Route::get('/bookstores', [ContactController::class, 'index'])->name('stores.index');

Route::get('/home', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

Route::get('books/search', [BookController::class, 'search'])->name('books.search');
Route::get('books/advanced-search', [BookController::class, 'advancedSearch'])->name('books.advanced-search');
Route::resource('books', BookController::class);
Route::post('/books/{book}/review', [BookReviewController::class, 'store'])->name('books.review.store')->middleware('auth');
Route::resource('reserve', App\Http\Controllers\BookReserveController::class)->only(['index', 'create', 'store']);
