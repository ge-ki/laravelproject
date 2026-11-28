<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class addservice extends Model
{
    //
     protected $fillable = [
        'service_name',
        'service_description',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
