<?php

namespace App\Domain\Handlers\Admin;

use App\Domain\Handlers\Handler;
use Illuminate\Support\Facades\Artisan;

class RunSeederHandler extends Handler
{
    /**
     * Run a database seeder class.
     *
     * @param array $params
     * @return array
     * @throws \Exception
     */
    public static function execute($params = []): array
    {
        $user = auth()->user();
        if (!$user) {
            throw new \Exception('Unauthenticated', 401);
        }

        if (!in_array((int)$user->role_access, [1, 7])) {
            throw new \Exception('Unauthorized', 403);
        }

        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        $class = $params['class'] ?? 'DatabaseSeeder';

        // Safety: Validate class name has only valid characters to prevent injection
        if (!preg_match('/^[a-zA-Z0-9_\\\\]+$/', $class)) {
            throw new \Exception('Invalid seeder class name format', 400);
        }

        $artisanParams = ['--force' => true];
        if ($class !== 'DatabaseSeeder') {
            $artisanParams['--class'] = $class;
        }

        // Try running seeder in-process first
        $exitCode = 0;
        $output = '';
        try {
            $exitCode = Artisan::call('db:seed', $artisanParams);
            $output = Artisan::output();
        } catch (\Exception $e) {
            $phpPath = config('deploy.php_path');
            if (!$phpPath) {
                $phpPath = (defined('PHP_BINARY') && !str_contains(PHP_BINARY, 'fpm') && !str_contains(PHP_BINARY, 'cgi')) ? PHP_BINARY : 'php';
            }
            $artisanPath = base_path('artisan');
            if (function_exists('shell_exec')) {
                $classArg = $class !== 'DatabaseSeeder' ? " --class={$class}" : "";
                $output = shell_exec("{$phpPath} {$artisanPath} db:seed{$classArg} --force 2>&1");
                $exitCode = (str_contains(strtolower($output), 'error') || str_contains(strtolower($output), 'exception')) ? 1 : 0;
            } else {
                throw $e;
            }
        }

        return [
            'exit_code' => $exitCode,
            'output' => $output,
            'success' => $exitCode === 0,
        ];
    }
}
