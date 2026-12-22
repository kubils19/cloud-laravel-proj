<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'));

Route::get('/about', fn () => view('about'));

Route::get('/api/durum', fn () => response()->json([
    'proje'  => 'Bulut Notları',
    'durum'  => 'çalışıyor',
    'php'    => PHP_VERSION,
    'zaman'  => now()->toDateTimeString(),
]));