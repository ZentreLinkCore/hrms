<?php

namespace App\Support\Migrations;

use Illuminate\Console\View\Components\Info;
use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Database\Events\MigrationsStarted;
use Illuminate\Database\Events\NoPendingMigrations;
use Illuminate\Database\Migrations\Migrator;

class CustomMigrator extends Migrator
{
    /**
     * Run an array of migrations.
     *
     * @param  array  $migrations
     * @param  array  $options
     * @return void
     */
    public function runPending(array $migrations, array $options = [])
    {
        if ($migrations === []) {
            $this->fireMigrationEvent(new NoPendingMigrations('up'));

            $this->write(Info::class, 'Nothing to migrate');

            return;
        }

        $batch = $this->repository->getNextBatchNumber();

        $pretend = $options['pretend'] ?? false;
        $step = $options['step'] ?? false;

        $this->fireMigrationEvent(new MigrationsStarted('up', $options));

        $this->write(Info::class, 'Running migrations.');

        $currentDate = null;
        $currentBatch = max(0, $batch - 1);

        foreach ($migrations as $file) {
            if ($step) {
                $currentBatch++;
            } else {
                $migrationName = $this->getMigrationName($file);
                $datePrefix = $this->extractDatePrefix($migrationName);

                if ($datePrefix !== $currentDate) {
                    $currentDate = $datePrefix;
                    $currentBatch++;
                }
            }

            $this->runUp($file, $currentBatch, $pretend);
        }

        $this->fireMigrationEvent(new MigrationsEnded('up', $options));

        $this->output?->writeln('');
    }

    /**
     * Extract the date prefix (YYYY_MM_DD) from a migration name.
     *
     * @param  string  $migrationName
     * @return string
     */
    protected function extractDatePrefix(string $migrationName): string
    {
        if (preg_match('/^(\d{4}_\d{2}_\d{2})/', $migrationName, $matches)) {
            return $matches[1];
        }

        return $migrationName;
    }
}
