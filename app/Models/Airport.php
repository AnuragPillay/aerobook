<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    protected $fillable =[
        'airport_id',
        'airport_name',
        'airport_location',
        'address'
    ];
}
