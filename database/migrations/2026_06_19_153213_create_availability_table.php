<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('availability', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->uuid('unit_id')->nullable();
            $table->date('available_date');

            $table->enum('status', [
                'available',
                'booked',
                'blocked',
                'maintenance'
            ])->default('available');

            $table->uuid('booking_id')->nullable();

            $table->decimal('price', 10, 2)->nullable();

            $table->timestamps();

            /*
            |-----------------------------------------
            | Constraints
            |-----------------------------------------
            */

            $table->unique(['unit_id', 'available_date']);

            $table->index('unit_id');
            $table->index('available_date');
            $table->index('status');

            /*
            |-----------------------------------------
            | Foreign Keys (FIXED ORDER + SAFE)
            |-----------------------------------------
            */

            $table->foreign('unit_id')
                ->references('id')
                ->on('units')
                ->cascadeOnDelete();

            // IMPORTANT FIX: only add FK if bookings table exists BEFORE this migration
            $table->foreign('booking_id')
                ->references('id')
                ->on('bookings')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availability');
    }
};