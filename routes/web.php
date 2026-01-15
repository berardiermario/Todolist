<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TodolistController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware('auth')->group(function () {
    Route::get('/todolist', [TodolistController::class, 'index'])->name('todolist.index');
    Route::post('/todolist', [TodolistController::class, 'store'])->name('todolist.store');
    Route::put('/todolist/{todolist}', [TodolistController::class, 'update'])->name('todolist.update');
    Route::delete('/todolist/{todolist}', [TodolistController::class, 'destroy'])->name('todolist.destroy');
});


require __DIR__.'/auth.php';
