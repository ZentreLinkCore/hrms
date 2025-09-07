<?php

namespace App\Http\Controllers\deployer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeployController extends Controller
{
    public function deploy()
    {
        $STATIC_KEY = 'd9F3kT8qP1xL6vWz';
        if (config('deploy.key') !== $STATIC_KEY) {
            abort(403, 'Unauthorized');
        }

        $repoDir = base_path();
        chdir($repoDir);

        shell_exec("git fetch origin staging/server 2>&1");

        $local  = trim(shell_exec("git rev-parse HEAD"));
        $remote = trim(shell_exec("git rev-parse origin/staging/server"));

        $newCommits = [];
        $changedFiles = [];
        $deploymentLogs = []; // Capture logs here

        if ($local !== $remote) {
            // New commits
            $commitLines = explode("\n", trim(shell_exec("git log $local..$remote --oneline")));
            $newCommits = $commitLines;

            // Changed files
            $fileLines = explode("\n", trim(shell_exec("git diff --name-status $local..$remote")));
            $changedFiles = $fileLines;

            // Pull latest
            $deploymentLogs[] = shell_exec("git reset --hard origin/staging/server 2>&1");

            // Composer
            $composerHome = $repoDir . '/.composer';
            if (!file_exists($composerHome)) mkdir($composerHome, 0755, true);
            $deploymentLogs[] = shell_exec("COMPOSER_HOME=$composerHome php composer.phar install --no-interaction --prefer-dist 2>&1");

            // Laravel caches
            $deploymentLogs[] = shell_exec("php artisan config:cache 2>&1");
            $deploymentLogs[] = shell_exec("php artisan route:cache 2>&1");
            $deploymentLogs[] = shell_exec("php artisan view:cache 2>&1");

            if (file_exists($repoDir . '/package.json')) {
                chdir($repoDir);
                $deploymentLogs[] = shell_exec("npm install 2>&1");
                $deploymentLogs[] = shell_exec("npm run build 2>&1");
            }
        }

        return view('deployer.deploy', compact('newCommits', 'changedFiles', 'local', 'remote', 'deploymentLogs'));
    }
}
