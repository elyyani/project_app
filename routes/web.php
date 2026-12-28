<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'index')->name('home');
Route::view('/login', 'login')->name('login');
Route::view('/profil', 'profil')->name('profil');
Route::view('/tiket', 'tiket')->name('tiket');
