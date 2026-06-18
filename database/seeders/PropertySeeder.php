<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Host User
            |--------------------------------------------------------------------------
            */
            $host = User::create([
                'name' => 'John Host',
                'email' => 'host@example.com',
                'password' => bcrypt('password'),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Property
            |--------------------------------------------------------------------------
            */
            $property = Property::create([
                'host_id' => $host->id,
                'title' => 'Coastal Stays Goa Portfolio',
                'slug' => 'coastal-stays-goa-portfolio',
                'description' => 'Professionally managed vacation rentals with beach access, pools, and direct booking support.',
                'property_type' => 'villa',
                'country' => 'India',
                'state' => 'Goa',
                'city' => 'North Goa',
                'postal_code' => '403001',
                'status' => 'active',
            ]);

            /*
            |--------------------------------------------------------------------------
            | Units
            |--------------------------------------------------------------------------
            */
            $unitA = Unit::create([
                'property_id' => $property->id,
                'name' => 'Cedar Ridge Villa',
                'unit_code' => 'A101',
                'base_price' => 12500,
                'max_guests' => 8,
                'bedrooms' => 4,
                'beds' => 5,
                'bathrooms' => 4,
                'is_active' => true,
            ]);

            $unitB = Unit::create([
                'property_id' => $property->id,
                'name' => 'Aspen Duplex - Unit A',
                'unit_code' => 'B101',
                'base_price' => 7800,
                'max_guests' => 5,
                'bedrooms' => 2,
                'beds' => 3,
                'bathrooms' => 2,
                'is_active' => true,
            ]);

            $unitC = Unit::create([
                'property_id' => $property->id,
                'name' => 'Aspen Duplex - Unit B',
                'unit_code' => 'C101',
                'base_price' => 8200,
                'max_guests' => 6,
                'bedrooms' => 3,
                'beds' => 3,
                'bathrooms' => 3,
                'is_active' => true,
            ]);

            $unitD = Unit::create([
                'property_id' => $property->id,
                'name' => 'Pike Place Loft',
                'unit_code' => 'D101',
                'base_price' => 9400,
                'max_guests' => 4,
                'bedrooms' => 2,
                'beds' => 2,
                'bathrooms' => 2,
                'is_active' => true,
            ]);

            $unitE = Unit::create([
                'property_id' => $property->id,
                'name' => 'South Beach Condo',
                'unit_code' => 'E101',
                'base_price' => 7200,
                'max_guests' => 4,
                'bedrooms' => 2,
                'beds' => 2,
                'bathrooms' => 2,
                'is_active' => true,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Availability (FIXED: UUID ADDED)
            |--------------------------------------------------------------------------
            */
            $availabilityRows = [];
            $units = [$unitA, $unitB, $unitC, $unitD, $unitE];

            foreach ($units as $unit) {

                $period = CarbonPeriod::create(
                    Carbon::today(),
                    Carbon::today()->addMonths(2)
                );

                foreach ($period as $date) {

                    $availabilityRows[] = [
                        'id' => (string) Str::uuid(), // ✅ FIX HERE (THIS WAS MISSING)
                        'unit_id' => $unit->id,
                        'available_date' => $date->format('Y-m-d'),
                        'status' => 'available',
                        'booking_id' => null,
                        'price' => $unit->base_price,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            Availability::insert($availabilityRows);

            /*
            |--------------------------------------------------------------------------
            | Booking #1 - Unit A
            |--------------------------------------------------------------------------
            */
            $booking1 = Booking::create([
                'unit_id' => $unitA->id,
                'booking_reference' => 'BK-1001',
                'guest_name' => 'Marcus Whitfield',
                'guest_email' => 'marcus@example.com',
                'guest_phone' => '9876543210',
                'check_in' => Carbon::today()->addDays(5),
                'check_out' => Carbon::today()->addDays(9),
                'nights' => 4,
                'total_amount' => 22000,
                'booking_type' => 'airbnb',
                'status' => 'confirmed',
            ]);

            Availability::where('unit_id', $unitA->id)
                ->whereBetween('available_date', [
                    Carbon::today()->addDays(5)->format('Y-m-d'),
                    Carbon::today()->addDays(8)->format('Y-m-d'),
                ])
                ->update([
                    'status' => 'booked',
                    'booking_id' => $booking1->id,
                ]);

            /*
            |--------------------------------------------------------------------------
            | Booking #2 - Unit B
            |--------------------------------------------------------------------------
            */
            $booking2 = Booking::create([
                'unit_id' => $unitB->id,
                'booking_reference' => 'BK-1002',
                'guest_name' => 'Sofia Rendon',
                'guest_email' => 'sofia@example.com',
                'guest_phone' => '9998877665',
                'check_in' => Carbon::today()->addDays(15),
                'check_out' => Carbon::today()->addDays(19),
                'nights' => 4,
                'total_amount' => 26000,
                'booking_type' => 'direct',
                'status' => 'confirmed',
            ]);

            Availability::where('unit_id', $unitB->id)
                ->whereBetween('available_date', [
                    Carbon::today()->addDays(15)->format('Y-m-d'),
                    Carbon::today()->addDays(18)->format('Y-m-d'),
                ])
                ->update([
                    'status' => 'booked',
                    'booking_id' => $booking2->id,
                ]);

            /*
            |--------------------------------------------------------------------------
            | Booking #3 - Unit C
            |--------------------------------------------------------------------------
            */
            $booking3 = Booking::create([
                'unit_id' => $unitC->id,
                'booking_reference' => 'BK-1003',
                'guest_name' => 'Priya Naidu',
                'guest_email' => 'priya.naidu@example.com',
                'guest_phone' => '8888877777',
                'check_in' => Carbon::today()->addDays(25),
                'check_out' => Carbon::today()->addDays(29),
                'nights' => 4,
                'total_amount' => 34000,
                'booking_type' => 'others',
                'status' => 'confirmed',
            ]);

            Availability::where('unit_id', $unitC->id)
                ->whereBetween('available_date', [
                    Carbon::today()->addDays(25)->format('Y-m-d'),
                    Carbon::today()->addDays(28)->format('Y-m-d'),
                ])
                ->update([
                    'status' => 'booked',
                    'booking_id' => $booking3->id,
                ]);

            /*
            |--------------------------------------------------------------------------
            | Booking #4 - Unit D
            |--------------------------------------------------------------------------
            */
            $booking4 = Booking::create([
                'unit_id' => $unitD->id,
                'booking_reference' => 'BK-1004',
                'guest_name' => 'Liam O Connor',
                'guest_email' => 'liam@example.com',
                'guest_phone' => '7777766666',
                'check_in' => Carbon::today()->addDays(10),
                'check_out' => Carbon::today()->addDays(14),
                'nights' => 4,
                'total_amount' => 42000,
                'booking_type' => 'airbnb',
                'status' => 'confirmed',
            ]);

            Availability::where('unit_id', $unitD->id)
                ->whereBetween('available_date', [
                    Carbon::today()->addDays(10)->format('Y-m-d'),
                    Carbon::today()->addDays(13)->format('Y-m-d'),
                ])
                ->update([
                    'status' => 'booked',
                    'booking_id' => $booking4->id,
                ]);

            Booking::create([
                'unit_id' => $unitC->id,
                'booking_reference' => 'BK-1005',
                'guest_name' => 'Devon Brooks',
                'guest_email' => 'devon@example.com',
                'guest_phone' => '6666655555',
                'check_in' => Carbon::today()->addDays(27),
                'check_out' => Carbon::today()->addDays(30),
                'nights' => 3,
                'total_amount' => 25500,
                'booking_type' => 'direct',
                'status' => 'confirmed',
            ]);

            $booking6 = Booking::create([
                'unit_id' => $unitA->id,
                'booking_reference' => 'BK-1006',
                'guest_name' => 'Jordan Reyes',
                'guest_email' => 'jordan@example.com',
                'guest_phone' => '9555512345',
                'check_in' => Carbon::today()->addDays(20),
                'check_out' => Carbon::today()->addDays(24),
                'nights' => 4,
                'total_amount' => 50000,
                'booking_type' => 'direct',
                'status' => 'confirmed',
            ]);

            Availability::where('unit_id', $unitA->id)
                ->whereBetween('available_date', [
                    Carbon::today()->addDays(20)->format('Y-m-d'),
                    Carbon::today()->addDays(23)->format('Y-m-d'),
                ])
                ->update([
                    'status' => 'booked',
                    'booking_id' => $booking6->id,
                ]);

            $booking7 = Booking::create([
                'unit_id' => $unitD->id,
                'booking_reference' => 'BK-1007',
                'guest_name' => 'Hannah Albright',
                'guest_email' => 'hannah@example.com',
                'guest_phone' => '9444412345',
                'check_in' => Carbon::today()->addDays(28),
                'check_out' => Carbon::today()->addDays(31),
                'nights' => 3,
                'total_amount' => 28200,
                'booking_type' => 'airbnb',
                'status' => 'confirmed',
            ]);

            Availability::where('unit_id', $unitD->id)
                ->whereBetween('available_date', [
                    Carbon::today()->addDays(28)->format('Y-m-d'),
                    Carbon::today()->addDays(30)->format('Y-m-d'),
                ])
                ->update([
                    'status' => 'booked',
                    'booking_id' => $booking7->id,
                ]);

            $booking8 = Booking::create([
                'unit_id' => $unitE->id,
                'booking_reference' => 'BK-1008',
                'guest_name' => 'Aiko Tanaka',
                'guest_email' => 'aiko@example.com',
                'guest_phone' => '9333312345',
                'check_in' => Carbon::today()->addDays(18),
                'check_out' => Carbon::today()->addDays(22),
                'nights' => 4,
                'total_amount' => 28800,
                'booking_type' => 'airbnb',
                'status' => 'confirmed',
            ]);

            Availability::where('unit_id', $unitE->id)
                ->whereBetween('available_date', [
                    Carbon::today()->addDays(18)->format('Y-m-d'),
                    Carbon::today()->addDays(21)->format('Y-m-d'),
                ])
                ->update([
                    'status' => 'booked',
                    'booking_id' => $booking8->id,
                ]);

            $booking9 = Booking::create([
                'unit_id' => $unitE->id,
                'booking_reference' => 'BK-1009',
                'guest_name' => 'Devon Brooks',
                'guest_email' => 'devon.brooks@example.com',
                'guest_phone' => '9222212345',
                'check_in' => Carbon::today()->addDays(20),
                'check_out' => Carbon::today()->addDays(24),
                'nights' => 4,
                'total_amount' => 29600,
                'booking_type' => 'direct',
                'status' => 'confirmed',
            ]);

            Availability::where('unit_id', $unitE->id)
                ->whereBetween('available_date', [
                    Carbon::today()->addDays(20)->format('Y-m-d'),
                    Carbon::today()->addDays(23)->format('Y-m-d'),
                ])
                ->update([
                    'status' => 'booked',
                    'booking_id' => $booking9->id,
                ]);

            Availability::where('unit_id', $unitB->id)
                ->whereBetween('available_date', [
                    Carbon::today()->addDays(6)->format('Y-m-d'),
                    Carbon::today()->addDays(7)->format('Y-m-d'),
                ])
                ->update(['status' => 'blocked']);

            Availability::where('unit_id', $unitC->id)
                ->where('available_date', Carbon::today()->addDays(12)->format('Y-m-d'))
                ->update(['status' => 'maintenance']);
        });
    }
}
