<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Library Routes
Route::middleware(['auth', 'verified'])->prefix('library')->name('library.')->group(function () {
    Route::view('authors', 'pages.library.authors')->name('authors');
    Route::view('publishers', 'pages.library.publishers')->name('publishers');
    Route::view('books', 'pages.library.books')->name('books');
    Route::view('students', 'pages.library.students')->name('students');
    Route::view('loans', 'pages.library.loans')->name('loans');
});

require __DIR__.'/settings.php';
