<?php

use Illuminate\Support\Facades\Route;

Route::get('{any}', function () {
    return view('welcome');
})->where('any', '.*');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
