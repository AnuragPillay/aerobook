<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Airline extends Model
{
    protected $fillable = [
        'airline_name',
        'logo',
        'support_email',
        'support_phone',
    
    ];
}
