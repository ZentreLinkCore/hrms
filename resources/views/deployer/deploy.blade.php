<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Deploy Status</title>
    <style>
        :root {
            --bg: #f4f6fb;
            --card-bg: #ffffff;
            --text: #1a2233;
            --muted: #6b7280;
            --border: #e5e9f0;
            --accent: #2563eb;
            --accent-soft: #eef2ff;
            --success-bg: #ecfdf3; --success-text: #067647; --success-border: #abefc6;
            --error-bg: #fef3f2; --error-text: #b42318; --error-border: #fecdca;
            --info-bg: #eff8ff; --info-text: #175cd3; --info-border: #b2ddff;
            --mono-bg: #0d1117; --mono-text: #c9d1d9;
            --shadow: 0 1px 2px rgba(16,24,40,.05), 0 1px 3px rgba(16,24,40,.1);
            --font: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            --mono-font: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0b0f19; --card-bg: #111827; --text: #e5e7eb; --muted: #9ca3af; --border: #1f2937;
                --accent: #60a5fa; --accent-soft: #1e293b;
                --success-bg: #052e1c; --success-text: #4ade80; --success-border: #166534;
                --error-bg: #2c0b0b; --error-text: #f87171; --error-border: #7f1d1d;
                --info-bg: #0c1e33; --info-text: #93c5fd; --info-border: #1e3a5f;
                --mono-bg: #05070d; --mono-text: #c9d1d9;
                --shadow: 0 1px 2px rgba(0,0,0,.4);
            }
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--text); font-family: var(--font); }
        .page { max-width: 860px; margin: 0 auto; padding: 28px 20px 60px; }

        .topbar {
            position: sticky; top: 0; z-index: 10;
            display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
            background: var(--card-bg); border: 1px solid var(--border); border-radius: 12px;
            padding: 14px 18px; margin-bottom: 20px; box-shadow: var(--shadow);
        }
        .topbar h1 { font-size: 16px; margin: 0; font-weight: 600; }
        .topbar .actions { display: flex; align-items: center; gap: 10px; }
        .updated-at { font-size: 12px; color: var(--muted); }

        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--accent); color: #fff; border: none; padding: 8px 14px;
            border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .btn:disabled { opacity: .6; cursor: not-allowed; }

        .status-banner {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px; border-radius: 10px; font-weight: 600; font-size: 14px;
            margin-bottom: 20px; border: 1px solid transparent;
        }
        .status-banner.success { background: var(--success-bg); color: var(--success-text); border-color: var(--success-border); }
        .status-banner.error { background: var(--error-bg); color: var(--error-text); border-color: var(--error-border); }
        .status-banner.up_to_date { background: var(--info-bg); color: var(--info-text); border-color: var(--info-border); }

        .card {
            background: var(--card-bg); border: 1px solid var(--border); border-radius: 12px;
            padding: 18px 20px; margin-bottom: 16px; box-shadow: var(--shadow);
        }
        .card h2 { font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); margin: 0 0 12px; }

        .commit-row { display: flex; align-items: center; gap: 10px; font-size: 13px; margin-bottom: 8px; }
        .commit-row:last-child { margin-bottom: 0; }
        .commit-label { color: var(--muted); min-width: 90px; }
        .hash { font-family: var(--mono-font); background: var(--accent-soft); color: var(--accent); padding: 2px 8px; border-radius: 6px; font-size: 12px; }

        ul.plain-list { list-style: none; margin: 0; padding: 0; max-height: 280px; overflow-y: auto; }
        ul.plain-list li { padding: 8px 0; border-bottom: 1px solid var(--border); font-size: 13px; font-family: var(--mono-font); }
        ul.plain-list li:last-child { border-bottom: none; }

        .file-list { list-style: none; margin: 0; padding: 0; max-height: 280px; overflow-y: auto; }
        .file-row { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid var(--border); font-size: 13px; }
        .file-row:last-child { border-bottom: none; }
        .file-path { font-family: var(--mono-font); word-break: break-all; }
        .diff-tag { flex: none; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px; min-width: 64px; text-align: center; }
        .diff-added { background: var(--success-bg); color: var(--success-text); }
        .diff-modified { background: var(--info-bg); color: var(--info-text); }
        .diff-deleted { background: var(--error-bg); color: var(--error-text); }
        .diff-renamed { background: var(--accent-soft); color: var(--accent); }
        .diff-other { background: var(--border); color: var(--muted); }

        .empty { color: var(--muted); font-style: italic; font-size: 13px; margin: 0; }

        .log-viewer {
            background: var(--mono-bg); color: var(--mono-text); font-family: var(--mono-font);
            font-size: 12.5px; line-height: 1.6; padding: 14px 16px; border-radius: 10px;
            max-height: 340px; overflow: auto; white-space: pre-wrap; word-wrap: break-word; margin: 0;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="topbar">
            <h1>Deployment Status</h1>
            <div class="actions">
                <span id="deploy-updated" class="updated-at"></span>
                <button id="deploy-btn" class="btn" type="button">🔄 Run Deploy Check</button>
            </div>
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
                        updatedAt.textContent = 'Failed: ' + err.message;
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
