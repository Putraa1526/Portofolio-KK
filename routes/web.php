<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/project', function () {
    return view('project');
});

Route::get('/hobby', function () {
    return view('hobby');
});