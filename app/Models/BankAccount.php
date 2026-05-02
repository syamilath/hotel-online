<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $fillable = ['bank_name', 'account_number', 'account_holder_name', 'description', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function restaurantOrderPayments()
    {
        return $this->hasMany(RestaurantOrderPayment::class);
    }
}
