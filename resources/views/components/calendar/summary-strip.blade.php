<section class="summary-strip" aria-label="Calendar summary">
    <div class="summary-item">
        <span>Bookings</span>
        <strong>{{ $totalBookings }}</strong>
    </div>
    <div class="summary-item">
        <span>Available nights</span>
        <strong>{{ $totalAvailable }}</strong>
    </div>
    <div class="summary-item">
        <span>Blocked</span>
        <strong>{{ $totalBlocked }}</strong>
    </div>
    <div class="summary-item">
        <span>Maintenance</span>
        <strong>{{ $totalMaintenance }}</strong>
    </div>
    <div class="summary-item">
        <span>Occupancy</span>
        <strong>{{ $occupancyRate }}%</strong>
    </div>
</section>
