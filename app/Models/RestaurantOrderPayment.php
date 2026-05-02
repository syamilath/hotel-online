<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantOrderPayment extends Model
{
    protected $fillable = [
        'restaurant_order_id',
        'amount',
        'payment_method',
        'payment_status',
        'payment_proof_path',
        'verification_status',
        'verification_note',
        'verified_by',
        'verified_at',
        'bank_account_id',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_status',
        'midtrans_settlement_time',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'verified_at' => 'datetime',
    ];

    public function restaurantOrder()
    {
        return $this->belongsTo(RestaurantOrder::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function verifiedByUser()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Helper methods
    public function isPending()
    {
        return $this->verification_status === 'pending';
    }

    public function isVerified()
    {
        return $this->verification_status === 'verified';
    }

    public function isRejected()
    {
        return $this->verification_status === 'rejected';
    }
}
