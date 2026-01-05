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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id('ticket_id');
            $table->foreignId('booking_id')->references('booking_id')->on('bookings')->onDelete('cascade');
            $table->foreignId('flight_id')->references('flight_id')->on('flights')->onDelete('cascade');
            $table->string('passenger_name');
            $table->string('seat_no');
            $table->enum('class',['economy','business']);
            $table->string('ticket_no');
            $table->enum('status',['issued','used','cancelled']);
            $table->timestamp('issued_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket');
    }
};
