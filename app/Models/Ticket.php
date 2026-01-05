<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'booking_id',
        'flight_id',
        'passenger_name',
        'seat_no',
        'class',
        'ticket_no',
        'status',
        'issued_at'
    ];

    protected $casts = [
        'issued_at' => 'datetime'
    ]
}
