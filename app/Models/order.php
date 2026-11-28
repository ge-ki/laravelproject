<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service;
use App\Models\addservice;
use App\Models\Orderservicce;
use App\Models\orderservice;



class order extends Model
{
  protected $fillable = [
        'customer_id',
        'vehicle_id',
        'service_id',
        'order_date',
        'received_by',
        'order_status',
    ];

  protected $hidden = [
    'password',
    'remember_token',
  ];
  public function customer()
  {
    return $this->belongsTo(addcust::class, 'customer_id');
  }

  public function vehicle()
  {
    return $this->belongsTo(addvehicle::class, 'vehicle_id');
  }

  public function service()
{
    return $this->belongsTo(addservice::class, 'service_id');
}

public function orderServices()
{
    return $this->hasMany(orderservice::class, 'order_id');
}
}
