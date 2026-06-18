<header class="calendar-header">
    <div>
        <div class="eyebrow">Calendar</div>
        <h1>Unified Calendar</h1>
        <p class="subtitle">All channels in one view · last sync 2 min ago</p>
    </div>

    <div class="head-actions">
        <a class="btn btn-ghost" href="{{ route('calendar.index', ['month' => now()->month, 'year' => now()->year, 'search' => $search]) }}">
            Refresh
        </a>
        <a class="btn" href="{{ route('calendar.index') }}">Block Dates</a>
    </div>
</header>
