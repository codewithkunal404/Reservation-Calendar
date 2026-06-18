<div class="legend" aria-label="Booking channels">
    @foreach($items as $item)
        <button class="legend-item channel-tab {{ $loop->first ? 'active' : '' }}" type="button" data-channel="{{ $item['type'] }}">
            <span class="legend-swatch swatch-{{ $item['type'] }}"></span>
            {{ $item['label'] }}
            @isset($item['count'])
                <span class="legend-count">{{ $item['count'] }}</span>
            @endisset
        </button>
    @endforeach

    @if($hasConflicts)
        <span class="legend-alert">
            <span aria-hidden="true">!</span>
            Conflict detected
        </span>
    @endif
</div>
