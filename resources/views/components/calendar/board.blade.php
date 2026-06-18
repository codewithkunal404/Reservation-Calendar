@if($units->isEmpty())
    <div class="calendar-board">
        <div class="empty-state">
            <strong>No units found</strong>
            <p>{{ $search ? 'Try another search term.' : 'Add units and availability to start using the calendar.' }}</p>
        </div>
    </div>
@else
    <div class="calendar-board" id="calendarBoard">
        <table class="calendar-table">
            <thead>
                <tr>
                    <th class="resource-heading">Property / Unit</th>
                    @foreach($days as $day)
                        <th class="day-heading {{ $day['is_today'] ? 'today' : '' }} {{ $day['is_weekend'] ? 'weekend' : '' }}">
                            <span class="day-name">{{ strtoupper(substr($day['name'], 0, 1)) }}</span>
                            <span class="day-num">{{ $day['num'] }}</span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($units as $unit)
                    <tr>
                        <th class="resource-cell" scope="row">
                            <span class="unit-name" title="{{ $unit['unit']['name'] }}">{{ $unit['unit']['name'] }}</span>
                            <span class="unit-meta">{{ $unit['property']['city'] }} - {{ $unit['host']['name'] }}</span>
                        </th>

                        @foreach($days as $day)
                            @php
                                $dateStr = $day['date'];
                                $avail = $unit['availability'][$dateStr] ?? null;
                                $cellClass = $avail === 'blocked' ? 'blocked' : ($avail === 'maintenance' ? 'maintenance' : '');
                                $booking = null;
                                $pillClass = '';

                                foreach ($unit['bookings'] as $b) {
                                    $checkIn = $b['check_in'];
                                    $checkOut = $b['check_out'];
                                    $lastNight = date('Y-m-d', strtotime($checkOut . ' -1 day'));

                                    if ($dateStr >= $checkIn && $dateStr < $checkOut) {
                                        $booking = $b;
                                        if ($dateStr === $checkIn && $dateStr === $lastNight) {
                                            $pillClass = 'booking-single';
                                        } elseif ($dateStr === $checkIn) {
                                            $pillClass = 'booking-start';
                                        } elseif ($dateStr === $lastNight) {
                                            $pillClass = 'booking-end';
                                        } else {
                                            $pillClass = 'booking-mid';
                                        }
                                        break;
                                    }
                                }

                                $bookingType = $booking['booking_type'] ?? 'direct';
                                $srcClass = match($bookingType) {
                                    'airbnb' => 'src-airbnb',
                                    'direct' => 'src-direct',
                                    default => 'src-others',
                                };
                            @endphp

                            <td class="day-cell {{ $cellClass }} {{ $day['is_today'] ? 'today' : '' }} {{ $day['is_weekend'] ? 'weekend' : '' }}">
                                @if($booking)
                                    <div class="has-tip">
                                        <span
                                            class="booking-bar {{ $srcClass }} {{ $pillClass }} is-visible-type"
                                            data-booking-type="{{ $bookingType }}"
                                            title="{{ $booking['guest_name'] }} - {{ $booking['type_label'] }} - {{ $booking['check_in'] }} to {{ $booking['check_out'] }}"
                                        >
                                            <span class="booking-content">
                                                <span class="booking-name">{{ $booking['guest_name'] }}</span>
                                                <span class="booking-meta">{{ $booking['type_label'] }} - {{ ucfirst($booking['status']) }}</span>
                                            </span>
                                        </span>
                                        <div class="tip">
                                            <strong>{{ $booking['guest_name'] }}</strong><br>
                                            {{ $booking['reference'] }} - {{ $booking['type_label'] }}<br>
                                            {{ $booking['check_in'] }} to {{ $booking['check_out'] }}<br>
                                            INR {{ number_format((float) $booking['total_amount']) }}
                                        </div>
                                    </div>
                                @elseif($avail === 'blocked')
                                    <span class="status-mark">Blocked</span>
                                @elseif($avail === 'maintenance')
                                    <span class="status-mark">Maint.</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
