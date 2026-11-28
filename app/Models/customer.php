<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class customer extends Model
{
    protected $fillable = [
        'id',
        'customerfirst_name',
        'customerlast_name',
        'customeremail',
        'customerphone',
        'added_date',
        'active',

    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
