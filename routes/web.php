<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

Route::get('/', function () {
    return view('welcome');
});

// route produk dengan parameter
Route::get('/produk/{value}', [ProdukController::class, 'show']);
