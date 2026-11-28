<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class addcust extends Model
{
     protected $fillable = [
         'customeremail',
        'customerfirst_name',
        'customerlast_name',
        'customerphone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
