<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/city-orders', function () {
    return view('city-orders');
});

Route::get('/customers', function () {
    return view('customers');
});
