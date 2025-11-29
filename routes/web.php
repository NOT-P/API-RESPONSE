<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

// Route::get('/', function () {
//     return view('index');
// });


Route::get('/', [ApiController::class, 'index']);
Route::post('/generate-product', [ApiController::class, 'generateProductContent'])->name('generate-product');