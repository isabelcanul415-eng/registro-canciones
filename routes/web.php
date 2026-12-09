<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CancionController;
use App\Http\Controllers\ArtistaController;
use App\Http\Controllers\AlbumController;

Route::get('/', function () { return view('welcome'); })->name('inicio');
Route::resource('canciones', CancionController::class);
Route::resource('artistas', ArtistaController::class)->except(['show']);
Route::resource('albums', AlbumController::class)->except(['show']);
