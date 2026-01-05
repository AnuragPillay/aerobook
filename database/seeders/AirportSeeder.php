<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AirportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('airports')->insert([
         
    [
        'airport_id' => 'LHR',
        'airport_name' => 'London Heathrow Airport',
        'airport_location' => 'London, United Kingdom',
        'address' => 'Longford TW6, London, United Kingdom',
    ],
    [
        'airport_id' => 'JFK',
        'airport_name' => 'John F. Kennedy International Airport',
        'airport_location' => 'New York, USA',
        'address' => 'Queens, NY 11430, United States',
    ],
    [
        'airport_id' => 'SYD',
        'airport_name' => 'Sydney Kingsford Smith Airport',
        'airport_location' => 'Sydney, Australia',
        'address' => 'Mascot NSW 2020, Australia',
    ],
    [
        'airport_id' => 'FRA',
        'airport_name' => 'Frankfurt am Main Airport',
        'airport_location' => 'Frankfurt, Germany',
        'address' => '60547 Frankfurt, Germany',
    ],
    [
    'airport_id' => 'ORD',
    'airport_name' => "O'Hare International Airport", // ✅ fixed
    'airport_location' => 'Chicago, USA',
    'address' => "10000 W O'Hare Ave, Chicago, IL 60666, United States", // ✅ fixed
    ],

    [
        'airport_id' => 'SFO',
        'airport_name' => 'San Francisco International Airport',
        'airport_location' => 'San Francisco, USA',
        'address' => 'San Francisco, CA 94128, United States',
    ],
    [
        'airport_id' => 'JNB',
        'airport_name' => 'O. R. Tambo International Airport',
        'airport_location' => 'Johannesburg, South Africa',
        'address' => '1 Jones Rd, Kempton Park, 1632, South Africa',
    ],
    [
        'airport_id' => 'ATL',
        'airport_name' => 'Hartsfield–Jackson Atlanta International Airport',
        'airport_location' => 'Atlanta, USA',
        'address' => '6000 N Terminal Pkwy, Atlanta, GA 30320, United States',
    ],
    [
        'airport_id' => 'LAX',
        'airport_name' => 'Los Angeles International Airport',
        'airport_location' => 'Los Angeles, USA',
        'address' => '1 World Way, Los Angeles, CA 90045, United States',
    ],
    [
        'airport_id' => 'CDG',
        'airport_name' => 'Charles de Gaulle Airport',
        'airport_location' => 'Paris, France',
        'address' => '95700 Roissy-en-France, France',
    ],
    [
        'airport_id' => 'EWR',
        'airport_name' => 'Newark Liberty International Airport',
        'airport_location' => 'Newark, USA',
        'address' => '3 Brewster Rd, Newark, NJ 07114, United States',
    ],
    [
        'airport_id' => 'MEL',
        'airport_name' => 'Melbourne Airport',
        'airport_location' => 'Melbourne, Australia',
        'address' => 'Melbourne Airport VIC 3045, Australia',
    ]
    ]);

}

}
