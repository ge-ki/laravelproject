<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class createordercustomer extends Model
{
    protected $fillable = [
        'customerfirst_name',
        'customerlast_name',
        'customeremail',
        'customerphone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
