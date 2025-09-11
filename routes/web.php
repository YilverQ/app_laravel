<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return to_route('product.index');
});


Route::controller(ProductController::class)->group(function (){
    Route::get('/products', 'index')->name('product.index');
    Route::get('/product/create', 'create')->name('product.create');
    Route::post('/product/store', 'store')->name('product.store');
    Route::get('/product/show/{item}', 'show')->name('product.show');
    Route::get('/product/edit/{item}', 'edit')->name('product.edit');
    Route::put('/product/update/{item}', 'update')->name('product.update');
    Route::delete('/product/delete/{item}', 'destroy')->name('product.destroy');
});