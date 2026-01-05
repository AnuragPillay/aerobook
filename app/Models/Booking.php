<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $primaryKey = 'booking_id';

    protected $fillable =[
        'user_id',
        'flight_id',
        'seats_economy_adults',
        'seats_economy_children',
        'seats_business_adults',
        'seats_business_children',
        'total_seats_economy',
        'total_seats_business',
        'total_amount',
        'status',
        'payment_status',
        'booking_date',
    ];

    protected $casts =[
        'booking date' => 'datetime'
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id', 'flight_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
