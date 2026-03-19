<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
    
Route::get('/hello', function () {
    return view('hello');
});

Route::get('/sau/dti', function () {
    return view('major.dti');
});
Route::get('/gift', function () {
    return view('product.gift.page');
});
    
Route::get('/toy', function () {
    return view('product.toy.page');
});

