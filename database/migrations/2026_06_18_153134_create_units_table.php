<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->uuid('property_id');

            $table->string('name');

            $table->string('unit_code')->unique();

            $table->integer('max_guests')->default(2);

            $table->integer('bedrooms')->default(1);
            $table->integer('beds')->default(1);
            $table->integer('bathrooms')->default(1);

            $table->decimal('base_price', 10, 2);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            /*
            |----------------------------------------
            | Index for performance (IMPORTANT)
            |----------------------------------------
            */
            $table->index('property_id');

            /*
            |----------------------------------------
            | Foreign Key
            |----------------------------------------
            */
            $table->foreign('property_id')
                ->references('id')
                ->on('properties')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};