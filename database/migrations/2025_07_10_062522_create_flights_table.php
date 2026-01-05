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
        Schema::create('flights', function (Blueprint $table) {
            $table->id("flight_id");

            $table->foreignId('airline_id')
                ->constrained('airlines')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->string('origin', 10);
            $table->string('destination', 10);

            $table->foreign('origin')->references('airport_id')->on('airports')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('destination')->references('airport_id')->on('airports')->onDelete('cascade')->onUpdate('cascade');

            $table->datetime('departure_time');
            $table->datetime('arrival_time');
            $table->integer('seats_economy');
            $table->integer('seats_business');
            $table->integer('available_economy');
            $table->integer('available_business');
            $table->decimal('price_economy');
            $table->decimal('price_business');
            $table->enum('status', ['pending', 'running', 'landed', 'cancelled', 'delayed'])->default('pending');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight');
    }
};
