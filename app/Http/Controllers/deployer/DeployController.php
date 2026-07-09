<?php

namespace App\Http\Controllers\deployer;

use App\Http\Controllers\Controller;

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

        $phpPath = config('deploy.php_path');
        if (!$phpPath) {
            $phpPath = (defined('PHP_BINARY') && !str_contains(PHP_BINARY, 'fpm') && !str_contains(PHP_BINARY, 'cgi')) ? PHP_BINARY : 'php';
        }
        $composerPath = config('deploy.composer_path', '/home/subhwgax/composer.phar');

        // Determine branch based on APP_ENV
        $appEnv = config('app.env');
        $branch = ($appEnv === 'production')
            ? 'master'
            : 'staging/server';

        $newCommits = [];
        $changedFiles = [];
        $deploymentLogs = [];
        $githubLogs = null;

        // Fetch latest changes
        $deploymentLogs[] = "Fetching latest changes from: {$branch}";
        $deploymentLogs[] = shell_exec("git fetch origin {$branch} 2>&1");

        $local = trim(shell_exec("git rev-parse HEAD 2>&1"));
        $remote = trim(shell_exec("git rev-parse origin/{$branch} 2>&1"));

        $deploymentLogs[] = "Local Commit: {$local}";
        $deploymentLogs[] = "Remote Commit: {$remote}";

        $hasChanges = ($local !== $remote);

        if ($hasChanges) {

            // Get commits
            $commitOutput = trim(shell_exec("git log {$local}..{$remote} --oneline 2>&1"));
            $newCommits = !empty($commitOutput)
                ? explode("\n", $commitOutput)
                : [];

            // Get changed files
            $fileOutput = trim(shell_exec("git diff --name-status {$local}..{$remote} 2>&1"));
            $changedFiles = !empty($fileOutput)
                ? explode("\n", $fileOutput)
                : [];

            // Pull latest code
            $deploymentLogs[] = "Resetting repository...";
            $deploymentLogs[] = shell_exec("git reset --hard origin/{$branch} 2>&1");

            // Composer Home
            $composerHome = storage_path('app/composer');

            if (!file_exists($composerHome)) {
                mkdir($composerHome, 0755, true);
            }

            // Composer Install
            $composerCommand =
                "COMPOSER_HOME={$composerHome} " .
                "{$phpPath} {$composerPath} install " .
                "--no-dev " .
                "--optimize-autoloader " .
                "--no-interaction " .
                "--prefer-dist 2>&1";

            $deploymentLogs[] = "Running Composer:";
            $deploymentLogs[] = $composerCommand;

            $composerOutput = [];
            $composerExitCode = 0;

            exec($composerCommand, $composerOutput, $composerExitCode);

            $deploymentLogs[] = implode("\n", $composerOutput);
            $deploymentLogs[] = "Composer Exit Code: {$composerExitCode}";

            // Laravel Optimize Commands
            $artisanCommands = [
                'optimize:clear',
                'config:cache',
                'route:cache',
                'view:cache',
            ];

            foreach ($artisanCommands as $artisanCommand) {
                $deploymentLogs[] = "Running artisan {$artisanCommand}";
                $deploymentLogs[] = shell_exec(
                    "{$phpPath} artisan {$artisanCommand} 2>&1"
                );
            }
        }

        // Trigger GitHub Action
        if ($hasChanges) {

            $token = config('deploy.github_token');

            $owner = 'ZentreLinkCore';
            $repo = 'hrms';
            $workflow_id = 'deploy.yml';

            $ch = curl_init();

            curl_setopt(
                $ch,
                CURLOPT_URL,
                "https://api.github.com/repos/{$owner}/{$repo}/actions/workflows/{$workflow_id}/dispatches"
            );

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);

            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer {$token}",
                "User-Agent: Laravel",
                "Content-Type: application/json",
                "Accept: application/vnd.github+json",
                "X-GitHub-Api-Version: 2022-11-28",
            ]);

            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'ref' => $branch,
                'inputs' => [
                    'branch' => $branch,
                ],
            ]));

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);

            curl_close($ch);

            if ($httpCode == 204) {
                $githubLogs = "✅ GitHub Action triggered successfully on branch: {$branch}";
            } else {
                $githubLogs = "❌ Failed to trigger GitHub Action (HTTP {$httpCode})";
                $githubLogs .= "\nResponse: " . ($response ?: $curlError);
            }
        } else {
            $githubLogs = "ℹ️ No changes detected. GitHub Action not triggered.";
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