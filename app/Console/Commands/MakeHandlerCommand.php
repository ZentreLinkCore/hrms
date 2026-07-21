<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeHandlerCommand extends Command
{
    protected $signature = 'make:handler {name}';
    protected $description = 'Create a new Handler class';

    public function handle()
    {
        $inputName = $this->argument('name');
        $baseDir = app_path('Handlers');

        // Convert input path to correct file system path
        $pathParts = explode('/', $inputName);
        $className = array_pop($pathParts);
        $subfolderPath = implode('/', $pathParts);

        $fullDirPath = $baseDir . ($subfolderPath ? '/' . $subfolderPath : '');
        $fullFilePath = $fullDirPath . '/Handle' . $className . '.php';

        // Namespace like App\Handlers\Test
        $namespace = 'App\\Handlers' . ($subfolderPath ? '\\' . str_replace('/', '\\', $subfolderPath) : '');

        // Create folder if needed
        if (!File::exists($fullDirPath)) {
            File::makeDirectory($fullDirPath, 0755, true);
        }

        // Prevent overwriting existing file
        if (File::exists($fullFilePath)) {
            $this->error("Service {$inputName} already exists.");
            return self::FAILURE;
        }

        // Create the class content
        $content = <<<PHP
        <?php

        namespace {$namespace};

        use App\Handlers\Handler;

        class Handle{$className} extends Handler
        {
            //
        }
        PHP;

        File::put($fullFilePath, $content);

        $this->info("Handler created at: app/Handlers/Handle{$className}.php");
        return self::SUCCESS;
    }
}
