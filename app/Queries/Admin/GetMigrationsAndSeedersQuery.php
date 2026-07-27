<?php

namespace App\Queries\Admin;

use App\Queries\Query;
use Illuminate\Support\Facades\DB;

class GetMigrationsAndSeedersQuery extends Query
{
    /**
     * Retrieve migration file statuses and available seeders.
     *
     * @param array $params
     * @return array
     */
    public static function execute($params = [])
    {
        // Get DB details
        $connection = config('database.default');
        
        $dbName = 'Unknown';
        $dbDriver = 'Unknown';
        try {
            $dbName = DB::connection()->getDatabaseName();
            $dbDriver = DB::connection()->getDriverName();
        } catch (\Exception $e) {
            // Ignore connection errors
        }

        // 1. Fetch applied migrations from database
        $applied = [];
        try {
            $applied = DB::table('migrations')
                ->pluck('batch', 'migration')
                ->all();
        } catch (\Exception $e) {
            // Migrations table might not exist if db is not setup
        }

        // 2. Scan migration files recursively
        $migrationFiles = [];
        $migrationsPath = database_path('migrations');
        if (is_dir($migrationsPath)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($migrationsPath, \FilesystemIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $filename = basename($file->getFilename(), '.php');
                    // Avoid registering helper sub-files that are not direct migration classes if any
                    $migrationFiles[$filename] = $file->getPathname();
                }
            }
        }

        $migrationsList = [];
        foreach ($migrationFiles as $name => $path) {
            $isApplied = isset($applied[$name]);
            $migrationsList[] = [
                'name' => $name,
                'status' => $isApplied ? 'applied' : 'pending',
                'batch' => $isApplied ? (int) $applied[$name] : null,
                'path' => str_replace(base_path() . DIRECTORY_SEPARATOR, '', $path),
            ];
        }

        // Sort migrations by name/timestamp (natural execution order)
        usort($migrationsList, function ($a, $b) {
            return strcmp($a['name'], $b['name']);
        });

        // 3. Scan seeder files recursively
        $seeders = [];
        $seedersPath = database_path('seeders');
        if (is_dir($seedersPath)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($seedersPath, \FilesystemIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $filename = basename($file->getFilename(), '.php');
                    $normalizedPath = str_replace('\\', '/', $file->getPathname());
                    $normalizedSeedersPath = str_replace('\\', '/', database_path('seeders') . '/');
                    $relativePath = str_replace($normalizedSeedersPath, '', $normalizedPath);
                    $relativePath = str_replace('.php', '', $relativePath);
                    $fqcn = 'Database\\Seeders\\' . str_replace('/', '\\', $relativePath);

                    $seeders[] = [
                        'name' => $filename,
                        'class' => $fqcn,
                        'path' => str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname()),
                    ];
                }
            }
        }

        // Sort seeders so DatabaseSeeder is first, followed by others alphabetically
        usort($seeders, function ($a, $b) {
            if ($a['name'] === 'DatabaseSeeder') return -1;
            if ($b['name'] === 'DatabaseSeeder') return 1;
            return strcmp($a['name'], $b['name']);
        });

        $totalApplied = 0;
        $pendingCount = 0;
        foreach ($migrationsList as $m) {
            if ($m['status'] === 'applied') {
                $totalApplied++;
            } else {
                $pendingCount++;
            }
        }
        $totalMigrations = count($migrationsList);

        return [
            'database' => [
                'connection' => $connection,
                'name' => $dbName,
                'driver' => $dbDriver,
            ],
            'migrations' => $migrationsList,
            'seeders' => $seeders,
            'counts' => [
                'total_migrations' => $totalMigrations,
                'applied_migrations' => $totalApplied,
                'pending_migrations' => $pendingCount,
                'seeders_count' => count($seeders),
            ]
        ];
    }
}
