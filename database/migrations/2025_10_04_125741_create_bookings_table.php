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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id('booking_id');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('flight_id')->references('flight_id')->on('flights')->onDelete('cascade');
            $table->integer('seats_economy_adults')->default(0);
            $table->integer('seats_economy_children')->default(0);
            $table->integer('seats_business_adults')->default(0);
            $table->integer('seats_business_children')->default(0);

            $table->integer('total_seats_economy')->default(0);
            $table->integer('total_seats_business')->default(0);

            $table->decimal('total_amount', 10, 2);
            
            $table->enum('status',['confirmed','cancelled','pending'])->default('confirmed');
            $table->enum('payment_status',['pending','paid','failed'])->default('pending');
            $table->timestamp('booking_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
