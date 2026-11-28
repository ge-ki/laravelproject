<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\order;
use App\Models\addservice;
class orderservice extends Model
{
    protected $table = 'orderservicces';

    protected $fillable = [
        'order_id',
        'service_id',
    ];

    public function order()
    {
        return $this->belongsTo(order::class, 'order_id');
    }

    public function service()
    {
        return $this->belongsTo(addservice::class, 'service_id');
    }
}
