<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class vehicles extends Model
{
        protected $fillable = [
            'id',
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
