<?php

use Illuminate\Support\Facades\Route;

use function Psy\bin;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home',function(){
    return view('home');
});