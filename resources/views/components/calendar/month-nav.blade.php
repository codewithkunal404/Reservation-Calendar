<section class="calendar-tools">
    <form method="GET" action="{{ route('calendar.index') }}" class="search-form">
        <input type="hidden" name="month" value="{{ $currentMonth }}">
        <input type="hidden" name="year" value="{{ $currentYear }}">
        <div class="search-wrap">
            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input class="search-input" name="search" value="{{ $search ?? '' }}" placeholder="Search unit, property, host, or guest" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-ghost">Search</button>
        @if($search)
            <a href="{{ route('calendar.index', ['month' => $currentMonth, 'year' => $currentYear]) }}" class="btn btn-ghost">Clear</a>
        @endif
    </form>

    <div class="month-nav" aria-label="Month navigation">
        <a href="{{ route('calendar.index', ['month' => $prevMonth, 'year' => $prevYear, 'search' => $search]) }}" class="btn btn-ghost">Previous</a>
        <div class="month-display">{{ $monthLabel }}</div>
        <a href="{{ route('calendar.index', ['month' => $nextMonth, 'year' => $nextYear, 'search' => $search]) }}" class="btn btn-ghost">Next</a>
    </div>
</section>
