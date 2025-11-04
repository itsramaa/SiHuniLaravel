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
        Schema::create('rooms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('property_id');
            $table->string('room_number', 20);
            $table->integer('floor_number')->nullable();
            $table->enum('room_type', ['single', 'double', 'shared', 'studio']);
            $table->integer('capacity')->nullable();
            $table->decimal('size_sqm', 6, 2)->nullable();
            $table->decimal('monthly_rent', 12, 2)->nullable();
            $table->decimal('deposit_amount', 12, 2)->nullable();
            $table->json('facilities')->nullable();
            $table->enum('occupancy_status', ['vacant', 'occupied', 'reserved', 'maintenance'])->default('vacant');
            $table->timestamp('last_occupied_date')->nullable();
            $table->timestamps();

            $table->foreign('property_id')->references('id')->on('properties')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
