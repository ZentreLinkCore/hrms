<div class="status-banner {{ $deployStatus }}">
    @switch($deployStatus)
        @case('success')
            ✅ Deployment completed successfully
            @break
        @case('error')
            ❌ Deployment failed — check the logs below
            @break
        @default
            ℹ️ No changes to deploy — already up to date
    @endswitch
</div>

<div class="section">
    <h2>Local Commit <span class="badge" title="{{ $local }}">{{ substr($local, 0, 10) }}</span></h2>
    <h2>Remote Commit <span class="badge" title="{{ $remote }}">{{ substr($remote, 0, 10) }}</span></h2>
</div>

<div class="section">
    <h2>New Commits</h2>
    @include('deployer.partials.list', ['items' => $newCommits, 'empty' => 'No new commits.'])
</div>

<div class="section">
    <h2>Changed Files</h2>
    @include('deployer.partials.list', ['items' => $changedFiles, 'empty' => 'No file changes.'])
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
        <pre style="background:#f4f4f4; padding:10px; border-radius:5px; max-height:300px; overflow:auto; white-space: pre-wrap; word-wrap: break-word;">@foreach($deploymentLogs as $log){{ $log }}
@endforeach</pre>
    @else
        <p class="empty">No deployment logs available. Everything is up-to-date.</p>
    @endif
</div>
