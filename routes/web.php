<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main');
});
Route::get('/action', function () {
    return view('action');
});
Route::get('/about', function () {
    return view('about', ["name" => "Kiagus Ahmad Farhan Aziz"]);
});
Route::get('/form', function () {
    return view('form');
});
