@php
    $statusIcon = ['success' => '✅', 'error' => '❌', 'up_to_date' => 'ℹ️'][$deployStatus] ?? 'ℹ️';
    $statusText = [
        'success' => 'Deployment completed successfully',
        'error' => 'Deployment failed — check the logs below',
        'up_to_date' => 'No changes to deploy — already up to date',
    ][$deployStatus] ?? '';
@endphp

<div class="status-banner {{ $deployStatus }}">
    <span>{{ $statusIcon }}</span>
    <span>{{ $statusText }}</span>
</div>

<div class="card">
    <h2>Commits</h2>
    <div class="commit-row">
        <span class="commit-label">Local</span>
        <span class="hash" title="{{ $local }}">{{ substr($local, 0, 10) }}</span>
    </div>
    <div class="commit-row">
        <span class="commit-label">Remote</span>
        <span class="hash" title="{{ $remote }}">{{ substr($remote, 0, 10) }}</span>
    </div>
</div>

<div class="card">
    <h2>New Commits ({{ count($newCommits) }})</h2>
    @if(count($newCommits))
        <ul class="plain-list">
            @foreach($newCommits as $commit)
                <li>{{ $commit }}</li>
            @endforeach
        </ul>
    @else
        <p class="empty">No new commits.</p>
    @endif
</div>

<div class="card">
    <h2>Changed Files ({{ count($changedFiles) }})</h2>
    @include('deployer.partials.changed-files', ['items' => $changedFiles])
</div>

<div class="card">
    <h2>Github Action</h2>
    @if($githubLogs)
        <p style="margin:0; font-size:13px; font-family: var(--mono-font); white-space: pre-wrap;">{{ $githubLogs }}</p>
    @else
        <p class="empty">No GitHub Action logs available.</p>
    @endif
</div>

<div class="card">
    <h2>Deployment Log</h2>
    @if(count($deploymentLogs))
        <pre class="log-viewer">@foreach($deploymentLogs as $log){{ $log }}
@endforeach</pre>
    @else
        <p class="empty">No deployment logs available. Everything is up-to-date.</p>
    @endif
</div>
