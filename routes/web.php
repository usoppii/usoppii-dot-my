<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/projects', 'projects')->name('projects');
Route::view('/notes', 'notes')->name('notes');
