<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;


//Route default (root) → arahkan ke login
Route::get('/', function () {
    return redirect()->route('login.index');
});

// Route untuk guest (belum login)
Route::middleware(['isGuest'])->group(function () {
    Route::get('/login', [TodoController::class, 'login'])->name('login.index');
    Route::post('/login', [TodoController::class, 'auth'])->name('login.auth');

    Route::get('/register', [TodoController::class, 'register'])->name('register');
    Route::post('/register', [TodoController::class, 'registerAccount'])->name('register.createAccount');
});

// Route untuk logout
Route::post('/logout', [TodoController::class, 'logout'])->name('logout');

// Route untuk yang sudah login
Route::middleware(['isLogin'])->prefix('todo')->name('todo.')->group(function () {
    Route::get('/', [TodoController::class, 'index'])->name('index');
    Route::get('/create', [TodoController::class, 'create'])->name('create');
    Route::post('/store', [TodoController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [TodoController::class, 'edit'])->name('edit');
    Route::patch('/update/{id}', [TodoController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [TodoController::class, 'destroy'])->name('destroy');
    Route::patch('/complated/{id}', [TodoController::class, 'updateTocomplated'])->name('update-complated');
});