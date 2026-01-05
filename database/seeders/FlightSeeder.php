<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
       DB::table('flights')->insert([

        [
            'airline_id'=> 5,
            'origin'=> 'JFK',
            'destination' => 'SYD',
            'departure_time' => Carbon::now()->addDays(1)->setHour(10)->setMinute(30),
            'scheduled_departure_time' => Carbon::now()->addDays(1)->setHour(10)->setMinute(30),
            'arrival_time' =>  Carbon::now()->addDays(2)->setHour(6)->setMinute(45),
            'seats_economy' => 200,
            'seats_business' => 90,
            'available_economy' => 200,
            'available_business' => 90,
            'price_economy' => 52000,
            'price_business' => 130000,
            'status'=> 'pending',
            'status_override'    => null

        ],

        

       ]);
    }
}
