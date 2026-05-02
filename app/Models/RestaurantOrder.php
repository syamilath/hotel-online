<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrder extends Model
{
    protected $fillable = ['user_id', 'booking_id', 'total_price', 'status', 'payment_method'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function details()
    {
        return $this->hasMany(RestaurantOrderDetail::class);
    }

    public function payment()
    {
        return $this->hasOne(RestaurantOrderPayment::class);
    }

    public function booking()
    {
        return $this->belongsTo(\App\Models\Booking::class);
    }
}
