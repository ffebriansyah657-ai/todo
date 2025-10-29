<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

// Route untuk user yang BELUM login
Route::middleware('isGuest')->group(function () {
    Route::get('/', [TodoController::class, 'login'])->name('login.index');
    Route::post('/login', [TodoController::class, 'auth'])->name('login.auth');

    Route::get('/register', [TodoController::class, 'register'])->name('register');
    Route::post('/register', [TodoController::class, 'registerAccount'])->name('register.createAccount');
});

// Route untuk logout (hanya bisa diakses kalau sudah login)
Route::get('/logout', [TodoController::class, 'logout'])->middleware('isLogin')->name('logout');

// Route untuk user yang SUDAH login, dan berada di halaman TODO
Route::middleware('isLogin')->prefix('/todo')->name('todo.')->group(function () {
    Route::get('/', [TodoController::class, 'index'])->name('index');
    Route::get('/create', [TodoController::class, 'create'])->name('create');
    Route::post('/store', [TodoController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [TodoControlller::class, 'edit'])->name('edit');
    Route::patch('/update/{id}', [TodoController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [TodoController::class, 'destroy'])->name('destroy');
    Route::patch('/complated/{id}', [TodoController::class, 'updateToComplated'])->name('update-complated');
});
