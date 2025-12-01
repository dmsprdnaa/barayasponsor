<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('company.index');
});

// Route login
Route::get('/login', function () {
    return view('auth.login'); // arahkan ke views/auth/login.blade.php
})->name('login');
