<?php

use Illuminate\Support\Facades\Route;

Route::get('/SUDeployer', function () {
    if (config('deploy.key') !== 'd9F3kT8qP1xL6vWz') {
        abort(403, 'Unauthorized');
    }

    $repoDir = '/home/subhwgax/subhrms.site';
    chdir($repoDir);

    $output = '';
    $output .= shell_exec("git fetch origin master 2>&1 && git reset --hard origin/master 2>&1");

    $composerHome = $repoDir . '/.composer';
    if (!file_exists($composerHome)) {
        mkdir($composerHome, 0755, true); 
    }
    $output .= shell_exec("COMPOSER_HOME=$composerHome php composer.phar install --no-interaction --prefer-dist 2>&1");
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
