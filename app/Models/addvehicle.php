<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class addvehicle extends Model
{
    protected $fillable = [
            'customer_id',

         'vehicle_year',
        'vehicle_make',
        'vehicle_model',
        'vehicle_type',
        'vehicle_mileage',
        'vehicle_tag',
        'vehicle_serial',
        'vehicle_color',


    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
