<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/Demo', function () {
    $url = route('Demo');
    return view('Demo', ['url' => $url]);
})->name('Demo');