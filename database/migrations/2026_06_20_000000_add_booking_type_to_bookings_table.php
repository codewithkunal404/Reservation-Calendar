<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'booking_type')) {
                $table->enum('booking_type', [
                    'airbnb',
                    'direct',
                    'others',
                ])->default('direct')->after('total_amount');
                $table->index('booking_type');
            }
        });
    }

    public function down(): void
    {
        // No-op: fresh installs already create booking_type in the bookings table migration.
    }
};
