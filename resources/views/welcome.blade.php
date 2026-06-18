<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Unified Calendar</title>
<style>
:root {
    --bg: #f7f5f2;
    --ink: #041437;
    --muted: #63708a;
    --line: #d9dee8;
    --panel: #ffffff;
    --airbnb: #ff5a64;
    --direct: #0d6b4f;
    --others: #7c3aed;
    --blocked: #edf0f4;
    --maintenance: #fff3cf;
    --warning: #ff5a1f;
}

* { box-sizing: border-box; }

body {
    margin: 0;
    min-height: 100vh;
    background: var(--bg);
    color: var(--ink);
    font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
}

a { color: inherit; text-decoration: none; }

.shell {
    width: min(100% - 54px, 1510px);
    margin: 0 auto;
    padding: 28px 0 32px;
}

.calendar-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 26px;
}

.eyebrow {
    color: #66738e;
    font-size: 13px;
    font-weight: 900;
    letter-spacing: .34em;
    margin-bottom: 10px;
    text-transform: uppercase;
}

h1 {
    margin: 0;
    color: #041437;
    font-size: clamp(34px, 4vw, 46px);
    line-height: .98;
    letter-spacing: 0;
}

.subtitle {
    margin: 16px 0 0;
    color: var(--muted);
    font-size: 16px;
}

.head-actions,
.legend,
.calendar-tools,
.month-nav {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.head-actions { justify-content: flex-end; }

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 49px;
    border: 1px solid #101b31;
    border-radius: 2px;
    padding: 0 21px;
    background: #101b31;
    color: #fff;
    font-size: 17px;
    font-weight: 800;
    cursor: pointer;
    white-space: nowrap;
}

.btn-ghost {
    background: #fff;
    color: #101b31;
}

.legend {
    gap: 24px;
    margin-bottom: 22px;
}

.legend-item {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    border: 0;
    background: transparent;
    color: #30405c;
    font: inherit;
    font-size: 14px;
    cursor: pointer;
    padding: 0;
}

.legend-item.active {
    color: #061537;
    font-weight: 800;
}

.legend-swatch {
    width: 15px;
    height: 15px;
    display: inline-block;
    border-radius: 0;
    background: #94a3b8;
}

.legend-count {
    color: var(--muted);
    font-size: 12px;
    font-weight: 800;
}

.swatch-all { background: #94a3b8; }
.swatch-airbnb, .src-airbnb { background: var(--airbnb); }
.swatch-direct, .src-direct { background: var(--direct); }
.swatch-others, .src-others { background: var(--others); }
.swatch-blocked { background: var(--blocked); border: 1px solid #c7ceda; }

.legend-alert {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: var(--warning);
    font-size: 14px;
    font-weight: 900;
}

.conflict-alert {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    margin-bottom: 20px;
    border: 1px solid var(--warning);
    background: #fff8ef;
    padding: 20px 22px;
    color: #b63800;
}

.conflict-alert strong {
    display: block;
    margin-bottom: 7px;
    font-size: 18px;
}

.conflict-alert p {
    margin: 0;
    color: #b63800;
    font-size: 14px;
}

.conflict-icon {
    color: var(--warning);
    font-size: 22px;
    line-height: 1;
}

.calendar-tools {
    justify-content: space-between;
    margin-bottom: 14px;
}

.search-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.search-wrap {
    position: relative;
    width: min(420px, 100vw);
}

.search-wrap svg {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
}

.search-input {
    width: 100%;
    min-height: 49px;
    border: 1px solid var(--line);
    border-radius: 2px;
    background: #fff;
    color: var(--ink);
    font: inherit;
    font-size: 15px;
    outline: none;
    padding: 0 14px 0 40px;
}

.month-display {
    min-width: 190px;
    color: #061537;
    font-size: 18px;
    font-weight: 900;
    text-align: center;
}

.search-badge {
    display: inline-flex;
    margin: 0 0 14px;
    color: var(--muted);
    font-size: 14px;
    font-weight: 700;
}

.summary-strip {
    display: grid;
    grid-template-columns: repeat(5, minmax(130px, 1fr));
    gap: 1px;
    margin-bottom: 16px;
    border: 1px solid var(--line);
    background: var(--line);
}

.summary-item {
    min-height: 74px;
    background: #fff;
    padding: 14px 16px;
}

.summary-item span {
    display: block;
    color: #66738e;
    font-size: 12px;
    font-weight: 900;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.summary-item strong {
    display: block;
    margin-top: 6px;
    color: #061537;
    font-size: 25px;
    line-height: 1;
}

.calendar-board {
    max-height: clamp(430px, 62vh, 680px);
    overflow: auto;
    border: 1px solid var(--line);
    background: #fff;
    scrollbar-gutter: stable;
    -webkit-overflow-scrolling: touch;
}

.calendar-table {
    width: max-content;
    min-width: 100%;
    table-layout: fixed;
    border-collapse: collapse;
}

.calendar-table th,
.calendar-table td {
    border-right: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
}

.calendar-table thead th {
    position: sticky;
    top: 0;
    z-index: 5;
}

.resource-heading,
.resource-cell {
    position: sticky;
    left: 0;
    z-index: 3;
    width: 325px;
    min-width: 325px;
    background: #fff;
    text-align: left;
}

.resource-heading {
    top: 0;
    z-index: 8;
    height: 58px;
    padding: 0 16px;
    color: #50607a;
    font-size: 12px;
    font-weight: 900;
    letter-spacing: .04em;
    text-transform: uppercase;
}

.day-heading {
    position: sticky;
    top: 0;
    z-index: 5;
    height: 58px;
    width: 58px;
    min-width: 58px;
    background: #fff;
    text-align: center;
    vertical-align: middle;
}

.day-heading.weekend { background: #fafbfc; }
.day-heading.today {
    background: #fff1f3;
    box-shadow: inset 0 3px 0 var(--airbnb);
}

.day-heading.today .day-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 28px;
    margin: 0 auto;
    border-radius: 50%;
    background: var(--airbnb);
    color: #fff;
}

.day-name,
.day-num {
    display: block;
    color: #061537;
    font-size: 13px;
    font-weight: 900;
    line-height: 1.15;
}

.day-name {
    color: #66738e;
    margin-bottom: 4px;
}

.resource-cell {
    padding: 0 16px;
    height: 82px;
    font-size: 18px;
    font-weight: 600;
    color: #001033;
}

.unit-name,
.unit-meta {
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.unit-meta {
    margin-top: 4px;
    color: var(--muted);
    font-size: 12px;
    font-weight: 700;
}

.day-cell {
    position: relative;
    width: 58px;
    min-width: 58px;
    height: 82px;
    padding: 0;
    background: #fff;
    vertical-align: middle;
}

.day-cell.weekend { background: #fbfcfd; }
.day-cell.today {
    background: #fff8f9;
    box-shadow: inset 2px 0 0 rgba(255, 90, 100, .35), inset -2px 0 0 rgba(255, 90, 100, .35);
}

.day-cell.today::before {
    content: "";
    position: absolute;
    inset: 0;
    border-left: 1px solid rgba(255, 90, 100, .55);
    border-right: 1px solid rgba(255, 90, 100, .55);
    pointer-events: none;
}
.day-cell.blocked { background: repeating-linear-gradient(-45deg, #eef1f5, #eef1f5 6px, #e3e8ef 6px, #e3e8ef 12px); }
.day-cell.maintenance { background: var(--maintenance); }

.booking-bar {
    display: flex;
    align-items: center;
    height: 58px;
    min-width: 100%;
    padding: 9px 10px;
    color: #fff;
    font-size: 13px;
    font-weight: 900;
    line-height: 1.2;
    overflow: hidden;
}

.booking-start { margin-left: 0; }
.booking-end { margin-right: 0; }
.booking-start,
.booking-mid,
.booking-end,
.booking-single { border-radius: 0; }

.booking-mid .booking-content,
.booking-end .booking-content {
    opacity: 0;
}

.booking-content {
    display: block;
    min-width: 0;
    max-width: 100%;
}

.booking-name,
.booking-meta {
    display: block;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.booking-name {
    font-size: 13px;
    font-weight: 950;
}

.booking-meta {
    margin-top: 3px;
    color: rgba(255,255,255,.82);
    font-size: 11px;
    font-weight: 800;
}

.calendar-filtered .booking-bar:not(.is-visible-type) {
    opacity: .16;
    filter: grayscale(1);
}

.status-mark {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #718096;
    font-size: 12px;
    font-weight: 900;
}

.has-tip { position: relative; }

.tip {
    display: none;
    position: absolute;
    left: 50%;
    bottom: calc(100% + 8px);
    transform: translateX(-50%);
    z-index: 20;
    min-width: 220px;
    padding: 11px 12px;
    border-radius: 2px;
    background: #111827;
    color: #fff;
    box-shadow: 0 14px 34px rgba(0,0,0,.22);
    font-size: 12px;
    line-height: 1.55;
    pointer-events: none;
}

.has-tip:hover .tip { display: block; }

.sync-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(190px, 1fr));
    gap: 18px;
    margin-top: 30px;
}

.sync-card {
    min-height: 122px;
    border: 1px solid var(--line);
    background: #fff;
    padding: 22px 20px;
}

.sync-label {
    color: #66738e;
    font-size: 13px;
    font-weight: 900;
    letter-spacing: .3em;
    text-transform: uppercase;
}

.sync-state {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 12px;
    color: #001033;
    font-size: 18px;
    font-weight: 900;
}

.sync-card p {
    margin: 8px 0 0;
    color: var(--muted);
    font-size: 13px;
}

.sync-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #10b981;
}

.sync-blocked { background: #f59e0b; }

.empty-state {
    padding: 72px 24px;
    text-align: center;
}

.empty-state strong {
    display: block;
    margin-bottom: 6px;
    font-size: 18px;
}

.empty-state p {
    margin: 0;
    color: var(--muted);
}

@media (max-width: 980px) {
    .shell {
        width: min(100% - 24px, 1510px);
        padding-top: 20px;
    }

    .calendar-header,
    .calendar-tools {
        align-items: stretch;
        flex-direction: column;
    }

    .head-actions,
    .month-nav,
    .search-form {
        justify-content: flex-start;
        width: 100%;
    }

    .search-wrap {
        width: 100%;
    }

    .sync-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .summary-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .calendar-board {
        max-height: 58vh;
    }

    .resource-heading,
    .resource-cell {
        width: 260px;
        min-width: 260px;
    }

    .day-heading,
    .day-cell {
        width: 56px;
        min-width: 56px;
    }
}

@media (max-width: 620px) {
    .shell {
        width: min(100% - 16px, 1510px);
        padding-top: 14px;
    }

    h1 {
        font-size: 32px;
    }

    .subtitle {
        font-size: 14px;
    }

    .btn,
    .search-form .btn,
    .head-actions .btn,
    .month-nav .btn {
        width: 100%;
    }

    .legend {
        gap: 12px 18px;
    }

    .calendar-board {
        max-height: 60vh;
        margin-left: -8px;
        margin-right: -8px;
        border-left: 0;
        border-right: 0;
    }

    .resource-heading,
    .resource-cell {
        width: 176px;
        min-width: 176px;
    }

    .resource-heading {
        padding: 0 10px;
        font-size: 10px;
    }

    .day-heading,
    .day-cell {
        width: 54px;
        min-width: 54px;
    }

    .resource-cell {
        height: 76px;
        padding: 0 10px;
        font-size: 14px;
    }

    .unit-meta {
        font-size: 11px;
    }

    .day-cell {
        height: 76px;
    }

    .booking-bar {
        height: 54px;
        padding: 8px 7px;
    }

    .booking-start .booking-content,
    .booking-single .booking-content,
    .booking-mid .booking-content,
    .booking-end .booking-content {
        opacity: 1;
    }

    .booking-name {
        font-size: 12px;
    }

    .booking-meta {
        font-size: 10px;
    }

    .sync-grid {
        grid-template-columns: 1fr;
    }

    .summary-strip {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>
<main class="shell">
    <x-calendar.header :search="$search" />

    @php
        $legendItems = [
            ['type' => 'all', 'label' => 'All', 'count' => $totalBookings],
            ['type' => 'airbnb', 'label' => 'Airbnb', 'count' => $bookingTypeCounts['airbnb'] ?? 0],
            ['type' => 'direct', 'label' => 'Direct', 'count' => $bookingTypeCounts['direct'] ?? 0],
            ['type' => 'others', 'label' => 'Others', 'count' => $bookingTypeCounts['others'] ?? 0],
        ];
    @endphp

    <x-calendar.legend :items="$legendItems" :has-conflicts="$conflicts->isNotEmpty()" />
    <x-calendar.conflict-alert :conflicts="$conflicts" />
    <x-calendar.month-nav
        :search="$search"
        :month-label="$monthLabel"
        :current-month="$currentMonth"
        :current-year="$currentYear"
        :prev-month="$prevMonth"
        :prev-year="$prevYear"
        :next-month="$nextMonth"
        :next-year="$nextYear"
    />

    @if($search)
        <div class="search-badge">Showing results for "{{ $search }}" - {{ $units->count() }} unit(s)</div>
    @endif

    <x-calendar.summary-strip
        :total-bookings="$totalBookings"
        :total-available="$totalAvailable"
        :total-blocked="$totalBlocked"
        :total-maintenance="$totalMaintenance"
        :occupancy-rate="$occupancyRate"
    />

    <x-calendar.board :units="$units" :days="$days" :search="$search" />

    <section class="sync-grid" aria-label="Channel sync status">
        @foreach($channelStatuses as $status)
            <x-calendar.sync-card
                :label="$status['label']"
                :state="$status['state']"
                :sync="$status['sync']"
                :type="$status['type']"
            />
        @endforeach
    </section>
</main>

<script>
document.querySelectorAll('.channel-tab').forEach((tab) => {
    tab.addEventListener('click', () => {
        const channel = tab.dataset.channel;
        const board = document.getElementById('calendarBoard');

        document.querySelectorAll('.channel-tab').forEach((item) => item.classList.remove('active'));
        tab.classList.add('active');

        if (!board) {
            return;
        }

        board.classList.toggle('calendar-filtered', channel !== 'all');
        board.querySelectorAll('.booking-bar').forEach((bar) => {
            bar.classList.toggle('is-visible-type', channel === 'all' || bar.dataset.bookingType === channel);
        });
    });
});
</script>
</body>
</html>
