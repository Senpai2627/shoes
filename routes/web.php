<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/shop', function () {
    return view('shop');
});

Route::get('/men', function () {
    return view('men');
});


Route::get('/women', function () {
    return view('women');
});

Route::get('/contact', function () {
    return view('contact');
});