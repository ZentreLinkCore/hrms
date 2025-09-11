<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Deploy Status</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
            .container { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            h1 { text-align: center; }
            .section { margin-bottom: 20px; }
            .section h2 { margin-bottom: 10px; color: #1d72b8; }
            ul { list-style: none; padding: 0; }
            li { padding: 5px 0; border-bottom: 1px solid #eee; }
            .badge { display: inline-block; background: #1d72b8; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 12px; margin-left: 5px; }
            .empty { color: #999; font-style: italic; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Deployment Status</h1>

            <div class="section">
                <h2>Local Commit <span class="badge">{{ $local }}</span></h2>
                <h2>Remote Commit <span class="badge">{{ $remote }}</span></h2>
            </div>

            <div class="section">
                <h2>New Commits</h2>
                @if(count($newCommits))
                    <ul>
                        @foreach($newCommits as $commit)
                            <li>{{ $commit }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="empty">No new commits.</p>
                @endif
            </div>

            <div class="section">
                <h2>Changed Files</h2>
                @if(count($changedFiles))
                <pre style="background:#f4f4f4; padding:10px; border-radius:5px; max-height:300px; overflow:auto; white-space: pre-wrap; word-wrap: break-word;">
                    <ul>
                        @foreach($changedFiles as $file)
                            <li>{{ $file }}</li>
                        @endforeach
                    </ul>
                </pre>
                @else
                    <p class="empty">No file changes.</p>
                @endif
            </div>

            <div class="section">
                <h2>Github Action</h2>
                @if($githubLogs)
                    <ul>
                        <li>{{ $githubLogs }}</li>
                    </ul>
                @else
                    <p class="empty">No GitHub Action logs available.</p>
                @endif
            </div>
            <div class="section">
                <h2>Deployment Completed</h2>
                @if(count($deploymentLogs))
                    <pre style="background:#f4f4f4; padding:10px; border-radius:5px; max-height:300px; overflow:auto; white-space: pre-wrap; word-wrap: break-word;">
            @foreach($deploymentLogs as $log)
            {!! $log !!}
            @endforeach
                    </pre>
                @else
                    <p class="empty">No deployment logs available. Everything is up-to-date.</p>
                @endif
            </div>
        </div>
    </body>
</html>