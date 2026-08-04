<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Deploy Status</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
            .container { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            h1 { text-align: center; margin-bottom: 4px; }
            .toolbar { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 20px; }
            .toolbar button {
                background: #1d72b8; color: #fff; border: none; padding: 8px 16px;
                border-radius: 6px; font-size: 14px; cursor: pointer;
            }
            .toolbar button:disabled { background: #9db8cb; cursor: not-allowed; }
            .toolbar .updated-at { font-size: 12px; color: #999; }
            .section { margin-bottom: 20px; }
            .section h2 { margin-bottom: 10px; color: #1d72b8; }
            ul { list-style: none; padding: 0; }
            li { padding: 5px 0; border-bottom: 1px solid #eee; }
            .badge { display: inline-block; background: #1d72b8; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 12px; margin-left: 5px; font-family: monospace; }
            .empty { color: #999; font-style: italic; }
            .status-banner { text-align: center; padding: 12px; border-radius: 6px; font-weight: bold; margin-bottom: 20px; }
            .status-banner.success { background: #e6f6ec; color: #1a7f37; }
            .status-banner.error { background: #fdecea; color: #b3261e; }
            .status-banner.up_to_date { background: #eef2f7; color: #4a5568; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Deployment Status</h1>

            <div class="toolbar">
                <button id="deploy-btn" type="button">🔄 Run Deploy Check</button>
                <span id="deploy-updated" class="updated-at"></span>
            </div>

            <div id="deploy-content">
                @include('deployer.partials.content', compact(
                    'newCommits', 'changedFiles', 'local', 'remote', 'deploymentLogs', 'githubLogs', 'deployStatus'
                ))
            </div>
        </div>

        <script>
            (function () {
                var btn = document.getElementById('deploy-btn');
                var content = document.getElementById('deploy-content');
                var updatedAt = document.getElementById('deploy-updated');
                var url = window.location.href;

                btn.addEventListener('click', function () {
                    btn.disabled = true;
                    btn.textContent = 'Deploying…';

                    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(function (res) {
                            if (!res.ok) {
                                throw new Error('Request failed with status ' + res.status);
                            }
                            return res.text();
                        })
                        .then(function (html) {
                            content.innerHTML = html;
                            updatedAt.textContent = 'Last checked: ' + new Date().toLocaleTimeString();
                        })
                        .catch(function (err) {
                            updatedAt.textContent = 'Failed to run deploy check: ' + err.message;
                        })
                        .finally(function () {
                            btn.disabled = false;
                            btn.textContent = '🔄 Run Deploy Check';
                        });
                });
            })();
        </script>
    </body>
</html>
