<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeQueryCommand extends Command
{
    protected $signature = 'make:query {name}';
    protected $description = 'Create a new Query class';

    public function handle()
    {
        $inputName = $this->argument('name');
        $baseDir = app_path('Domain/Queries');

        // Convert input path to correct file system path
        $pathParts = explode('/', $inputName);
        $className = array_pop($pathParts);
        $subfolderPath = implode('/', $pathParts);

        $fullDirPath = $baseDir . ($subfolderPath ? '/' . $subfolderPath : '');
        $fullFilePath = $fullDirPath . '/Handle' . $className . 'Query.php';

        // Namespace like App\Domain\Queries\Test
        $namespace = 'App\\Domain\\Queries' . ($subfolderPath ? '\\' . str_replace('/', '\\', $subfolderPath) : '');

        // Create folder if needed
        if (!File::exists($fullDirPath)) {
            File::makeDirectory($fullDirPath, 0755, true);
        }

        // Prevent overwriting existing file
        if (File::exists($fullFilePath)) {
            $this->error("Query {$inputName} already exists.");
            return self::FAILURE;
        }

        // Create the class content
        $content = <<<PHP
        <?php

        namespace {$namespace};

        use App\Domain\Queries\Query;

        class Handle{$className}Query extends Query
        {
            //
        }
        PHP;

        File::put($fullFilePath, $content);

        $this->info("Query created at: app/Domain/Queries/Handle{$inputName}Query.php");
        return self::SUCCESS;
    }
}
