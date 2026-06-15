<?php

use App\Http\Controllers\ProductWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('product')->controller(ProductWebController::class)->group(function(){
    Route::get('/','index')->name('products.index');
    Route::get('/create','create')->name('product.create');
    Route::post('/','store')->name('product.store');
});
