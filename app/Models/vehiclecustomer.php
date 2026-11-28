<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vehiclecustomer extends Model
{
     protected $fillable = [
         'vehicle_year',
        'vehicle_make',
        'vehicle_model',
        'vehicle_tag',
        'vehicle_serial',
        'vehicle_color',
        'vehicle_mileage',



    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
