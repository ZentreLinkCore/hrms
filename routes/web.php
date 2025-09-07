<?php

use App\Http\Controllers\deployer\DeployController;
use Illuminate\Support\Facades\Route;


Route::get('/SUDeployer', [DeployController::class, 'deploy']);

Route::get('/', function () {
    return view('web.app');
});

Route::get('{any}', function () {
    return view('web.app');
})->where('any', '.*');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
