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

        // Determine branch based on APP_ENV
        $appEnv = config('app.env');
        $branch = ($appEnv === 'production') ? 'master' : 'staging/server';

        $newCommits = [];
        $changedFiles = [];
        $deploymentLogs = [];

        // Fetch latest from remote
        exec("git fetch origin $branch 2>&1", $output, $exitCode);
        $deploymentLogs[] = "Git fetch (exit code $exitCode):\n" . implode("\n", $output);

        $local  = trim(shell_exec("git rev-parse HEAD"));
        $remote = trim(shell_exec("git rev-parse origin/$branch"));

        if ($local !== $remote) {
            // New commits
            $newCommits = explode("\n", trim(shell_exec("git log $local..$remote --oneline")));
            $deploymentLogs[] = "New commits:\n" . implode("\n", $newCommits);

            // Changed files
            $changedFiles = explode("\n", trim(shell_exec("git diff --name-status $local..$remote")));
            $deploymentLogs[] = "Changed files:\n" . implode("\n", $changedFiles);

            // Pull latest
            exec("git reset --hard origin/$branch 2>&1", $output, $exitCode);
            $deploymentLogs[] = "Git reset (exit code $exitCode):\n" . implode("\n", $output);

            // Composer install
            $composerHome = $repoDir . '/tmp';
            if (!file_exists($composerHome)) mkdir($composerHome, 0755, true);

            exec("COMPOSER_HOME=$composerHome /opt/cpanel/composer/bin/composer install --no-interaction --prefer-dist 2>&1", $output, $exitCode);
            $deploymentLogs[] = "Composer install (exit code $exitCode):\n" . implode("\n", $output);

            // Laravel caches
            $artisanCommands = [
                'php artisan config:cache',
                'php artisan route:cache',
                'php artisan view:cache'
            ];

            foreach ($artisanCommands as $command) {
                exec("$command 2>&1", $output, $exitCode);
                $deploymentLogs[] = "$command (exit code $exitCode):\n" . implode("\n", $output);
            }
        } else {
            $deploymentLogs[] = "✅ No new commits. The branch '$branch' is up to date.";
        }

        // --- GitHub Action Trigger Section ---
        $token       = config('deploy.github_token'); // store your PAT in .env
        $owner       = 'SUBuilder';
        $repo        = 'hrms';
        $workflow_id = 'deploy.yml'; // workflow file name or workflow ID

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.github.com/repos/$owner/$repo/actions/workflows/$workflow_id/dispatches");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: token $token",
            "User-Agent: Laravel",
            "Content-Type: application/json",
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            "ref" => $branch
        ]));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 204) {
            $githubLogs = "✅ GitHub Action triggered successfully on branch: $branch";
        } else {
            $githubLogs = "❌ Failed to trigger GitHub Action. Response: $response";
        }

        return view('deployer.deploy', compact(
            'newCommits',
            'changedFiles',
            'local',
            'remote',
            'deploymentLogs',
            'githubLogs'
        ));
    }
}
