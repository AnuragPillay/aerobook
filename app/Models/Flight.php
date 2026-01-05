<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Flight extends Model
{
    protected $table = 'flights';
    protected $primaryKey = 'flight_id';

    // If you want mass assignment for these fields
    protected $fillable = [
        'airline_id',
        'origin',
        'destination',
        'departure_time',
        'arrival_time',
        'seats_economy',
        'seats_business',
        'available_economy',
        'available_business',
        'price_economy',
        'price_business',
        'status',
    ];

    // Automatically cast these to Carbon instances
    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'price_economy' => 'decimal:2',
        'price_business' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id','id');
    }


    public function originAirport()
    {
        return $this->belongsTo(Airport::class, 'origin', 'airport_id');
    }

    public function destinationAirport()
    {
        return $this->belongsTo(Airport::class, 'destination', 'airport_id');
    }

    /**
     * Dynamic real-time status calculation.
     */
    public function getCurrentStatusAttribute()
{
    $now = Carbon::now();

    // 1. If admin explicitly overrides (highest priority)
    if (!is_null($this->status_override)) {
        return ucfirst($this->status_override);
    }

    // 2. If manually cancelled (always respected)
    if ($this->status === 'cancelled') {
        return 'Cancelled';
    }

    // 3. If delayed
     if ($this->status === 'delayed') {
    // Departure delay case — before departure
    if ($now->lt($this->departure_time)) {
        return 'Delayed';
    }

    // Arrival delay case — in air but before delayed arrival
    if ($now->gte($this->departure_time) && $now->lt($this->arrival_time)) {
        // If delay type was 'departure', mark Running, else keep Delayed
        return $this->delay_type === 'departure' ? 'Running' : 'Delayed';
    }

    // After delayed arrival → landed
    if ($now->gte($this->arrival_time)) {
        return 'Landed';
    }
}

    // 4. Normal dynamic statuses
    if ($now->lt($this->departure_time)) {
        return 'Pending'; // Scheduled
    }

    if ($now->gte($this->departure_time) && $now->lt($this->arrival_time)) {
        return 'Running'; // In Air
    }

    if ($now->gte($this->arrival_time)) {
        return 'Landed';
    }

    // 5. Fallback
    return ucfirst($this->status);
}


}
