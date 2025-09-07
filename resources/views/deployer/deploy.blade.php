<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deployment Status</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h1 {
            text-align: center;
            color: #1d72b8;
            margin-bottom: 30px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section h2 {
            margin-bottom: 12px;
            font-size: 18px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .badge {
            display: inline-block;
            background: #1d72b8;
            color: #fff;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 13px;
        }
        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        li {
            padding: 8px 12px;
            margin-bottom: 5px;
            border-left: 4px solid #1d72b8;
            background: #f9f9f9;
            border-radius: 4px;
            font-size: 14px;
        }
        li:nth-child(odd) {
            background: #f0f4f8;
        }
        pre {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 8px;
            max-height: 300px;
            overflow: auto;
            font-size: 13px;
            line-height: 1.4;
        }
        .empty {
            color: #999;
            font-style: italic;
        }
        .status-icon {
            display: inline-block;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #1d72b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Deployment Status</h1>

        <div class="section">
            <h2><span class="status-icon"></span> Local Commit <span class="badge">{{ $local }}</span></h2>
            <h2><span class="status-icon"></span> Remote Commit <span class="badge">{{ $remote }}</span></h2>
        </div>

        <div class="section">
            <h2><span class="status-icon"></span> New Commits</h2>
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
            <h2><span class="status-icon"></span> Changed Files</h2>
            @if(count($changedFiles))
                <ul>
                    @foreach($changedFiles as $file)
                        <li>{{ $file }}</li>
                    @endforeach
                </ul>
            @else
                <p class="empty">No file changes.</p>
            @endif
        </div>

        <div class="section">
            <h2><span class="status-icon"></span> Deployment Logs</h2>
            @if(count($deploymentLogs))
                <pre>
                    @foreach($deploymentLogs as $log)
                    {{ $log }}
                    @endforeach
                </pre>
            @else
                <p class="empty">No deployment logs available. Everything is up-to-date.</p>
            @endif
        </div>
    </div>
</body>
</html>
