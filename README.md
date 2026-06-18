# Unified Calendar Module

A Laravel calendar module for managing property/unit availability and bookings across multiple booking channels.

The calendar is designed for host/property-management workflows and includes:

- Month-based reservation calendar
- Sticky property/unit column
- Sticky date header
- Horizontal and vertical calendar scrolling
- Current date highlighting
- Booking channel colors
- Airbnb, Direct, and Others booking types
- Blocked and maintenance availability states
- Conflict detection for overlapping bookings
- Responsive mobile layout
- Reusable Blade calendar components

## Tech Stack

- Laravel 12
- PHP 8.2+
- Blade components
- Eloquent models and migrations

## Main Files

- `routes/web.php` - calendar route
- `app/Http/Controllers/CalendarController.php` - calendar data shaping and conflict detection
- `resources/views/welcome.blade.php` - main calendar page and styles
- `resources/views/components/calendar/` - reusable calendar UI components
- `database/seeders/PropertySeeder.php` - demo property, unit, availability, and booking data
- `database/migrations/2026_06_18_153340_create_bookings_table.php` - bookings table with `booking_type`
- `database/migrations/2026_06_20_000000_add_booking_type_to_bookings_table.php` - compatibility migration for existing databases

## Calendar Components

The calendar UI is split into reusable Blade components:

- `calendar.header` - title and action buttons
- `calendar.legend` - channel legend and filter controls
- `calendar.conflict-alert` - double-booking warning banner
- `calendar.month-nav` - search and month navigation
- `calendar.summary-strip` - booking, availability, blocked, maintenance, and occupancy totals
- `calendar.board` - scrollable calendar grid
- `calendar.sync-card` - channel sync status cards

## Booking Types

Bookings support the following `booking_type` values:

- `airbnb`
- `direct`
- `others`

These values are used by the controller and Blade views to color bookings and filter channel visibility.

## Setup

Install dependencies:

```bash
composer install
```

Create the environment file:

```bash
copy .env.example .env
php artisan key:generate
```

Run migrations and seed demo data:

```bash
php artisan migrate:fresh --seed
```

Start the local server:

```bash
php artisan serve
```

Then open:

```text
http://127.0.0.1:8000
```

## Testing

Run the Laravel test suite:

```bash
php artisan test
```

Current expected result:

```text
2 passed
```

## Seeder Notes

`PropertySeeder` creates:

- A host user
- One sample property portfolio
- Multiple units
- Two months of availability rows
- Confirmed bookings across Airbnb, Direct, and Others
- Blocked dates
- Maintenance dates
- Sample overlapping bookings for conflict alert testing

To refresh the demo calendar data:

```bash
php artisan migrate:fresh --seed
```

## UI Notes

The calendar board supports:

- X-axis scrolling for many days
- Y-axis scrolling for many units
- Sticky top date header
- Sticky left property/unit column
- Mobile-friendly horizontal scrolling
- Booking bands with guest name, booking type, and status

## Default Route

The default calendar route is:

```php
Route::get('/', [CalendarController::class, 'index'])->name('calendar.index');
```
