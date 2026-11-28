<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class employee extends Model
{
    protected $fillable = [
         'active',
        'first_name',
        'last_name',
        'email',
        'phone',
        'added_date',
        'manager_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
