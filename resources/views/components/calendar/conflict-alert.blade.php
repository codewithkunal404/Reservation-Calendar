@if($conflicts->isNotEmpty())
    <section class="conflict-alert" aria-label="Calendar conflicts">
        <div class="conflict-icon" aria-hidden="true">!</div>
        <div>
            <strong>{{ $conflicts->count() }} double-booking {{ \Illuminate\Support\Str::plural('conflict', $conflicts->count()) }} detected</strong>
            <p>
                @foreach($conflicts->take(3) as $conflict)
                    <span>{{ $conflict['unit'] }} ({{ $conflict['first'] }} / {{ $conflict['second'] }}, {{ $conflict['date'] }})</span>@if(! $loop->last) - @endif
                @endforeach
            </p>
        </div>
    </section>
@endif
