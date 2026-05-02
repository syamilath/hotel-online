<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantMenu extends Model
{
    protected $fillable = ['name', 'description', 'price', 'foto_url', 'status'];

    public function orderDetails()
    {
        return $this->hasMany(RestaurantOrderDetail::class);
    }
}
