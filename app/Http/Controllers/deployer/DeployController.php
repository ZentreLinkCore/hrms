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

        // --- Local Deployment Section ---
        shell_exec("git fetch origin $branch 2>&1");

        $local  = trim(shell_exec("git rev-parse HEAD"));
        $remote = trim(shell_exec("git rev-parse origin/$branch"));

        $newCommits = [];
        $changedFiles = [];
        $deploymentLogs = [];
        $githubLogs = null;

        if ($local !== $remote) {
            // New commits
            $commitLines = explode("\n", trim(shell_exec("git log $local..$remote --oneline")));
            $newCommits = $commitLines;

            // Changed files
            $fileLines = explode("\n", trim(shell_exec("git diff --name-status $local..$remote")));
            $changedFiles = $fileLines;

            // Pull latest
            $deploymentLogs[] = shell_exec("git reset --hard origin/$branch 2>&1");

            // Composer
            $composerHome = $repoDir . '/tmp';
            if (!file_exists($composerHome)) mkdir($composerHome, 0755, true);
            $output = shell_exec("COMPOSER_HOME=$composerHome /opt/cpanel/composer/bin/composer install --no-interaction --prefer-dist 2>&1");
            $cleanOutput = preg_replace('/\e\[[0-9;]*m/', '', $output);
            $deploymentLogs[] = trim($cleanOutput);

            // Laravel caches
            $deploymentLogs[] = shell_exec("php artisan config:cache 2>&1");
            $deploymentLogs[] = shell_exec("php artisan route:cache 2>&1");
            $deploymentLogs[] = shell_exec("php artisan view:cache 2>&1");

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
                "ref" => $branch,
                "inputs" => [
                    "branch" => $branch
                ]
            ]));

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode == 204) {
                $githubLogs = "✅ GitHub Action triggered successfully on branch: $branch";
            } else {
                $githubLogs = "❌ Failed to trigger GitHub Action. Response: $response";
            }
        }

        return view('deployer.deploy', compact('newCommits', 'changedFiles', 'local', 'remote', 'deploymentLogs', 'githubLogs'));
    }
}