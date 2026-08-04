<?php

namespace App\Http\Controllers\deployer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DeployController extends Controller
{
    /**
     * Resolve a CLI PHP binary for running composer/artisan during deploy.
     *
     * This controller executes under the web SAPI (e.g. LiteSpeed's lsphp), so
     * PHP_BINARY typically points at a non-CLI binary that Composer refuses to
     * use ("Composer cannot be run safely on non-CLI SAPIs ..."). We therefore
     * only trust PHP_BINARY when it is genuinely CLI, then derive/probe a CLI
     * binary next to it (cPanel/LiteSpeed lay their CLI beside lsphp), and fall
     * back to `php` on PATH. Set DEPLOY_PHP_PATH to skip this entirely.
     */
    private function resolveCliPhpBinary(): string
    {
        if (PHP_SAPI === 'cli' && defined('PHP_BINARY') && PHP_BINARY !== '') {
            return PHP_BINARY;
        }

        $candidates = [];

        // e.g. /usr/local/bin/lsphp -> /usr/local/bin/php, or the ea-php CLI
        // path (/opt/cpanel/ea-phpXX/root/usr/bin/lsphp -> .../php).
        if (defined('PHP_BINARY') && PHP_BINARY !== '') {
            $candidates[] = preg_replace('/lsphp\d*$/', 'php', PHP_BINARY);
        }

        $candidates[] = '/usr/local/bin/php';
        $candidates[] = '/usr/bin/php';

        foreach ($candidates as $candidate) {
            if ($candidate && $candidate !== PHP_BINARY && @is_executable($candidate)) {
                return $candidate;
            }
        }

        return 'php';
    }

    /**
     * Composer/artisan/git output can carry ANSI color escape codes (e.g. from
     * `artisan package:discover --ansi` in composer's post-autoload-dump
     * script). There's no terminal to render them here, so strip them before
     * the raw output reaches the deploy log view.
     */
    private function stripAnsi(?string $text): string
    {
        return preg_replace('/\x1B\[[0-9;]*[a-zA-Z]/', '', (string) $text);
    }

    public function deploy(Request $request)
    {
        $STATIC_KEY = 'd9F3kT8qP1xL6vWz';

        if (config('deploy.key') !== $STATIC_KEY) {
            abort(403, 'Unauthorized');
        }

        $repoDir = base_path();
        chdir($repoDir);

        // Composer aborts on a non-CLI SAPI (this webhook runs under LiteSpeed's
        // lsphp), so both composer and artisan must be invoked with a real CLI
        // binary. Pin it via DEPLOY_PHP_PATH, otherwise resolve one.
        $phpPath = config('deploy.php_path') ?: $this->resolveCliPhpBinary();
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
        $deployStatus = 'up_to_date';

        // Fetch latest changes
        $deploymentLogs[] = "Fetching latest changes from: {$branch}";
        $deploymentLogs[] = $this->stripAnsi(shell_exec("git fetch origin {$branch} 2>&1"));

        $local = trim(shell_exec("git rev-parse HEAD 2>&1"));
        $remote = trim(shell_exec("git rev-parse origin/{$branch} 2>&1"));

        $deploymentLogs[] = "Local Commit: {$local}";
        $deploymentLogs[] = "Remote Commit: {$remote}";

        $hasChanges = ($local !== $remote);

        if ($hasChanges) {

            // Get commits
            $commitOutput = trim($this->stripAnsi(shell_exec("git log {$local}..{$remote} --oneline 2>&1")));
            $newCommits = !empty($commitOutput)
                ? explode("\n", $commitOutput)
                : [];

            // Get changed files
            $fileOutput = trim($this->stripAnsi(shell_exec("git diff --name-status {$local}..{$remote} 2>&1")));
            $changedFiles = !empty($fileOutput)
                ? explode("\n", $fileOutput)
                : [];

            // Pull latest code
            $deploymentLogs[] = "Resetting repository...";
            $deploymentLogs[] = $this->stripAnsi(shell_exec("git reset --hard origin/{$branch} 2>&1"));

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

            $deploymentLogs[] = $this->stripAnsi(implode("\n", $composerOutput));
            $deploymentLogs[] = "Composer Exit Code: {$composerExitCode}";

            $deployStatus = ($composerExitCode === 0) ? 'success' : 'error';

            // Laravel Optimize Commands
            $artisanCommands = [
                'optimize:clear',
                'config:cache',
                'route:cache',
                'view:cache',
            ];

            foreach ($artisanCommands as $artisanCommand) {
                $deploymentLogs[] = "Running artisan {$artisanCommand}";
                $deploymentLogs[] = $this->stripAnsi(shell_exec(
                    "{$phpPath} artisan {$artisanCommand} 2>&1"
                ));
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

        $view = $request->ajax() ? 'deployer.partials.content' : 'deployer.deploy';

        return view($view, compact(
            'newCommits',
            'changedFiles',
            'local',
            'remote',
            'deploymentLogs',
            'githubLogs',
            'deployStatus'
        ));
    }
}