<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class addemployee extends Model
{
    //
     protected $fillable = [
         'email',
        'first_name',
        'last_name',
        'phone',
        'manager_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
