<?php

use Illuminate\Support\Facades\Route;

Route::get('/SUDeployer', function () {
    if (env('DEPLOY_KEY') !== 'd9F3kT8qP1xL6vWz') {
        abort(403, 'Unauthorized');
    }

    $repoDir = base_path();
    chdir($repoDir);

    // 1. Pull latest code
    $output = shell_exec("git fetch origin master 2>&1 && git reset --hard origin/master 2>&1");

    // 2. Install/update PHP dependencies
    $output .= shell_exec("composer install --no-interaction --prefer-dist 2>&1");

    // 3. Clear and cache Laravel
    $output .= shell_exec("php artisan config:cache 2>&1");
    $output .= shell_exec("php artisan route:cache 2>&1");
    $output .= shell_exec("php artisan view:cache 2>&1");

    return response("<pre>$output</pre>");
});

Route::get('/', function () {
    return view('web.app');
});

Route::get('{any}', function () {
    return view('web.app');
})->where('any', '.*');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
