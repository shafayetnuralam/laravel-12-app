<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('home/', function () {
//     return view('home');
// });
// route::redirect('/home', '/');

Route::view('/home', 'home');

Route::get('about/{name}',function ($name) {
    // echo "Hello, $name";
    return view('about', ['name' => $name]);
});