<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('migrator', function ($app) {
            $repository = $app['migration.repository'];

            return new \App\Support\Migrations\CustomMigrator($repository, $app['db'], $app['files'], $app['events']);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        DB::enableQueryLog();
        $this->loadMigrationsFrom([
            database_path('migrations'),
            database_path('migrations/*'),
            database_path('migrations/**/*'),
        ]);
    }
}
