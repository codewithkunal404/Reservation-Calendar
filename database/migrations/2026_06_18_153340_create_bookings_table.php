<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->uuid('unit_id');

            $table->string('booking_reference')->unique();

            $table->string('guest_name');
            $table->string('guest_email');
            $table->string('guest_phone');

            $table->date('check_in');
            $table->date('check_out');

            $table->integer('nights');

            $table->decimal('total_amount', 10, 2);

            $table->enum('booking_type', [
                'airbnb',
                'direct',
                'others',
            ])->default('direct');

            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled'
            ])->default('pending');

            $table->timestamps();

            /*
            |----------------------------------------
            | Index (IMPORTANT for calendar queries)
            |----------------------------------------
            */
            $table->index('unit_id');
            $table->index('booking_type');
            $table->index(['check_in', 'check_out']);

            /*
            |----------------------------------------
            | Foreign Key
            |----------------------------------------
            */
            $table->foreign('unit_id')
                ->references('id')
                ->on('units')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
