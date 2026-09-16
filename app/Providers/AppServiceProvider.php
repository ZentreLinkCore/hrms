<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Override the migrator with our date-based batch numbering. We must use
        // extend() rather than singleton(): the framework's MigrationServiceProvider
        // is a DeferrableProvider that also binds 'migrator', and it loads *after*
        // this provider (when the migrate command is resolved), overwriting a plain
        // singleton binding. Extenders survive that re-bind and run last, so ours wins.
        $this->app->extend('migrator', function ($migrator, $app) {
            return new \App\Support\Migrations\CustomMigrator(
                $app['migration.repository'],
                $app['db'],
                $app['files'],
                $app['events']
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        date_default_timezone_set(config('app.timezone', 'Asia/Manila'));
        DB::enableQueryLog();
        $this->loadMigrationsFrom([
            database_path('migrations'),
            database_path('migrations/*'),
            database_path('migrations/**/*'),
        ]);

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(strtolower((string) $request->input('email')).'|'.$request->ip());
        });
    }
}
