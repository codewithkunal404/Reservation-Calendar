<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $month  = (int) $request->get('month', now()->month);
        $year   = (int) $request->get('year',  now()->year);

        // Clamp month
        if ($month < 1 || $month > 12) { $month = now()->month; }

        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        /* ── Build days array ── */
        $days = [];
        $today = Carbon::today();
        for ($d = $startOfMonth->copy(); $d->lte($endOfMonth); $d->addDay()) {
            $days[] = [
                'date'       => $d->format('Y-m-d'),
                'num'        => $d->day,
                'name'       => $d->format('D'),   // Mon, Tue …
                'is_today'   => $d->isSameDay($today),
                'is_weekend' => $d->isWeekend(),
            ];
        }

        /* ── Query units ── */
        $query = Unit::with([
            'property.host',
            'bookings' => function ($q) use ($startOfMonth, $endOfMonth) {
                // Only load bookings that overlap this month
                $q->where('check_in',  '<=', $endOfMonth->format('Y-m-d'))
                  ->where('check_out', '>=', $startOfMonth->format('Y-m-d'));
            },
            'availability' => function ($q) use ($startOfMonth, $endOfMonth) {
                $q->whereBetween('available_date', [
                    $startOfMonth->format('Y-m-d'),
                    $endOfMonth->format('Y-m-d'),
                ]);
            },
        ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('property', fn($q2) =>
                      $q2->where('title', 'like', "%{$search}%")
                         ->orWhere('city',  'like', "%{$search}%")
                  )
                  ->orWhereHas('property.host', fn($q3) =>
                      $q3->where('name', 'like', "%{$search}%")
                  )
                  ->orWhereHas('bookings', fn($q4) =>
                      $q4->where('guest_name', 'like', "%{$search}%")
                  );
            });
        }

        $rawUnits = $query->get();

        /* ── Shape data for view ── */
        $units = $rawUnits->map(function ($unit) {
            return [
                'unit_id' => $unit->id,

                'unit' => [
                    'id'   => $unit->id,
                    'name' => $unit->name,
                ],

                'property' => [
                    'id'   => $unit->property->id   ?? null,
                    'city' => $unit->property->city  ?? '—',
                ],

                'host' => [
                    'id'   => $unit->property->host->id    ?? null,
                    'name' => $unit->property->host->name  ?? '—',
                ],

                'bookings' => $unit->bookings->map(fn($b) => [
                    'id'           => $b->id,
                    'guest_name'   => $b->guest_name,
                    'guest_email'  => $b->guest_email,
                    'check_in'     => $b->check_in,
                    'check_out'    => $b->check_out,
                    'total_amount' => $b->total_amount,
                    'status'       => $b->status,
                    'source'       => $b->source ?? 'direct',
                ])->toArray(),

                'availability' => $unit->availability
                    ->mapWithKeys(fn($a) => [
                        (string) $a->available_date => $a->status
                    ])
                    ->toArray(),
            ];
        });

        /* ── Totals for summary strip ── */
        $totalBookings = $units->sum(fn($u) => count($u['bookings']));
        $totalBlocked  = $units->sum(fn($u) =>
            collect($u['availability'])->filter(fn($s) => $s === 'blocked')->count()
        );

        /* ── Prev / next month ── */
        $prev = $startOfMonth->copy()->subMonth();
        $next = $startOfMonth->copy()->addMonth();

        return view('welcome', [
            'units'        => $units,
            'days'         => $days,
            'search'       => $search,
            'monthLabel'   => $startOfMonth->format('F Y'),
            'currentMonth' => $month,
            'currentYear'  => $year,
            'prevMonth'    => $prev->month,
            'prevYear'     => $prev->year,
            'nextMonth'    => $next->month,
            'nextYear'     => $next->year,
            'totalBookings' => $totalBookings,
            'totalBlocked'  => $totalBlocked,
        ]);
    }
}