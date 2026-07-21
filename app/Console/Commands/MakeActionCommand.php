<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeActionCommand extends Command
{
    protected $signature = 'make:action {name}';
    protected $description = 'Create a new Action class';

    public function handle()
    {
        $inputName = $this->argument('name');
        $baseDir = app_path('Actions');

        // Convert input path to correct file system path
        $pathParts = explode('/', $inputName);
        $className = array_pop($pathParts);
        $subfolderPath = implode('/', $pathParts);

        $fullDirPath = $baseDir . ($subfolderPath ? '/' . $subfolderPath : '');
        $fullFilePath = $fullDirPath . '/' . $className . 'Action.php';

        // Namespace like App\Actions\Payroll
        $namespace = 'App\\Actions' . ($subfolderPath ? '\\' . str_replace('/', '\\', $subfolderPath) : '');

        // Create folder if needed
        if (!File::exists($fullDirPath)) {
            File::makeDirectory($fullDirPath, 0755, true);
        }

        // Prevent overwriting existing file
        if (File::exists($fullFilePath)) {
            $this->error("Action {$inputName} already exists.");
            return self::FAILURE;
        }

        // Create the class content
        $content = <<<PHP
        <?php

        namespace {$namespace};

        use App\Actions\Action;

        class {$className}Action extends Action
        {
            public static function execute(\$params = [])
            {
                //
            }
        }
        PHP;

        File::put($fullFilePath, $content);

        $this->info("Action created at: app/Actions/{$className}Action.php");
        return self::SUCCESS;
    }
}
