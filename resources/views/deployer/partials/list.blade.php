@if(count($items))
    <ul>
        @foreach($items as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
@else
    <p class="empty">{{ $empty }}</p>
@endif
