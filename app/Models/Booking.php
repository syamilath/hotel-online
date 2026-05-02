<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['guest_id', 'room_id', 'check_in', 'check_out', 'nights', 'include_breakfast', 'total_price', 'status'];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'include_breakfast' => 'boolean',
        'total_price' => 'decimal:2',
    ];

    public function guest()
    {
        return $this->belongsTo(User::class, 'guest_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function restaurantOrders()
    {
        return $this->hasMany(\App\Models\RestaurantOrder::class);
    }
}
