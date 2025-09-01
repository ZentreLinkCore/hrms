<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeServiceCommand extends Command
{
    protected $signature = 'make:service {name}';
    protected $description = 'Create a new Service class';

    public function handle()
    {
        $inputName = $this->argument('name');
        $baseDir = app_path('Domain/Services');

        // Convert input path to correct file system path
        $pathParts = explode('/', $inputName);
        $className = array_pop($pathParts);
        $subfolderPath = implode('/', $pathParts);

        $fullDirPath = $baseDir . ($subfolderPath ? '/' . $subfolderPath : '');
        $fullFilePath = $fullDirPath . '/' . $className . 'Service.php';

        // Namespace like App\Domain\Services\Test
        $namespace = 'App\\Domain\\Services' . ($subfolderPath ? '\\' . str_replace('/', '\\', $subfolderPath) : '');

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

        use App\Domain\Services\Service;

        class {$className}Service extends Service
        {
            //
        }
        PHP;

        File::put($fullFilePath, $content);

        $this->info("Service created at: app/Domain/Services/{$inputName}Service.php");
        return self::SUCCESS;
    }
}
