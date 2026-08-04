@if(count($items))
    <ul class="file-list">
        @foreach($items as $item)
            @php
                $parts = preg_split('/\s+/', trim($item), 2);
                $code = $parts[0] ?? '';
                $file = $parts[1] ?? $item;
                $codeMap = [
                    'A' => ['label' => 'Added', 'class' => 'diff-added'],
                    'M' => ['label' => 'Modified', 'class' => 'diff-modified'],
                    'D' => ['label' => 'Deleted', 'class' => 'diff-deleted'],
                    'R' => ['label' => 'Renamed', 'class' => 'diff-renamed'],
                ];
                $meta = $codeMap[substr($code, 0, 1)] ?? ['label' => $code ?: '?', 'class' => 'diff-other'];
            @endphp
            <li class="file-row">
                <span class="diff-tag {{ $meta['class'] }}">{{ $meta['label'] }}</span>
                <span class="file-path">{{ $file }}</span>
            </li>
        @endforeach
    </ul>
@else
    <p class="empty">No file changes.</p>
@endif
