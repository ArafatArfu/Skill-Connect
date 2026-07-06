<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/auth', function () {
    return view('pages.auth');
})->name('auth');
