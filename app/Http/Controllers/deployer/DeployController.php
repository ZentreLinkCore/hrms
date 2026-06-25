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
        $hasChanges = ($local !== $remote);

        if ($hasChanges) {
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
            $composerPath = config('deploy.composer_path', 'composer');
            
            // If the composer path points to a file, run it with the php prefix to avoid shebang path issues on cPanel
            if (str_contains($composerPath, '/') || str_contains($composerPath, '\\')) {
                $command = "COMPOSER_HOME=$composerHome php $composerPath install --no-interaction --prefer-dist 2>&1";
            } else {
                $command = "COMPOSER_HOME=$composerHome $composerPath install --no-interaction --prefer-dist 2>&1";
            }
            $output = shell_exec($command);
            $cleanOutput = preg_replace('/\e\[[0-9;]*m/', '', $output);
            $deploymentLogs[] = trim($cleanOutput);

            // Laravel caches
            $deploymentLogs[] = shell_exec("php artisan config:cache 2>&1");
            $deploymentLogs[] = shell_exec("php artisan route:cache 2>&1");
            $deploymentLogs[] = shell_exec("php artisan view:cache 2>&1");
        }

        // --- GitHub Action Trigger Section (Always run if there were changes) ---
        if ($hasChanges) {
            $token       = config('deploy.github_token'); // store your PAT in .env
            $owner       = 'ZentreLinkCore'; // owner of the repository
            $repo        = 'hrms'; // name of the repository
            $workflow_id = 'deploy.yml'; // workflow file name or workflow ID

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api.github.com/repos/$owner/$repo/actions/workflows/$workflow_id/dispatches");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer $token",
                "User-Agent: Laravel",
                "Content-Type: application/json",
                "Accept: application/vnd.github+json",
                "X-GitHub-Api-Version: 2022-11-28",
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                "ref" => $branch,
                "inputs" => [
                    "branch" => $branch
                ]
            ]));

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($httpCode == 204) {
                $githubLogs = "✅ GitHub Action triggered successfully on branch: $branch";
            } else {
                $errorMsg = $response ?: $curlError;
                $githubLogs = "❌ Failed to trigger GitHub Action (HTTP $httpCode). Branch: $branch, Error: $errorMsg";
            }
        } else {
            $githubLogs = "ℹ️ No changes detected. GitHub Action not triggered.";
        }

        return view('deployer.deploy', compact('newCommits', 'changedFiles', 'local', 'remote', 'deploymentLogs', 'githubLogs'));
    }
}