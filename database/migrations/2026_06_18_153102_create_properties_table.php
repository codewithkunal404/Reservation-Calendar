<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
         $table->uuid('id')->primary();

    $table->uuid('host_id');

    $table->string('title');
    $table->string('slug')->unique();

    $table->text('description')->nullable();

    $table->string('property_type'); // villa apartment house

    $table->string('country');
    $table->string('state');
    $table->string('city');

    $table->string('postal_code')->nullable();

    $table->decimal('latitude',10,7)->nullable();
    $table->decimal('longitude',10,7)->nullable();

    $table->string('status')->default('active');

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
