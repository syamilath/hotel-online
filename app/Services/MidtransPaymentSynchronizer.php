<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\RestaurantOrderPayment;
use Illuminate\Support\Facades\DB;

class MidtransPaymentSynchronizer
{
    public function __construct(
        protected MidtransService $midtransService = new MidtransService()
    ) {}

    public function syncBookingPayment(Payment $payment, ?object $status = null): ?object
    {
        if ($payment->payment_method !== 'midtrans' || !$payment->midtrans_order_id) {
            return null;
        }

        // Ambil status dari Midtrans jika tidak disediakan
        $status ??= $this->midtransService->getTransactionStatus($payment->midtrans_order_id);

        return $this->applyStatusToBookingPayment($payment, $status);
    }

    public function syncRestaurantPayment(RestaurantOrderPayment $payment, ?object $status = null): ?object
    {
        if ($payment->payment_method !== 'midtrans' || !$payment->midtrans_order_id) {
            return null;
        }

        // Ambil status dari Midtrans jika tidak disediakan
        $status ??= $this->midtransService->getTransactionStatus($payment->midtrans_order_id);

        return $this->applyStatusToRestaurantPayment($payment, $status);
    }

    protected function applyStatusToBookingPayment(Payment $payment, object $status): object
    {
        $transactionStatus = $status->transaction_status ?? null;
        $fraudStatus = $status->fraud_status ?? null;

        DB::transaction(function () use ($payment, $status, $transactionStatus, $fraudStatus) {
            if (in_array($transactionStatus, ['capture', 'settlement'], true)) {
                if ($fraudStatus === 'challenge') {
                    $payment->update([
                        'midtrans_transaction_id' => $status->transaction_id ?? null,
                        'midtrans_status' => 'challenge',
                        'payment_status' => 'pending',
                        'verification_status' => 'pending',
                    ]);
                } else {
                    // 1. Update Tabel Payment
                    $payment->update([
                        'midtrans_transaction_id' => $status->transaction_id ?? null,
                        'midtrans_status' => $transactionStatus,
                        'payment_status' => 'completed',
                        'verification_status' => 'verified',
                        'verified_at' => $payment->verified_at ?? now(),
                        'midtrans_settlement_time' => $payment->midtrans_settlement_time ?? now(),
                    ]);

                    // 2. Update Tabel Booking (Penting!)
                    if ($payment->booking) {
                        $payment->booking->update(['status' => 'confirmed']);

                    // 3. Update related restaurant orders when booking payment covers combined room+restaurant order.
                    if ($payment->booking->restaurantOrders()->exists()) {
                        $payment->booking->restaurantOrders()->update(['status' => 'confirmed']);
                    }

                    // 4. Update Status Kamar jadi Occupied
                    if ($payment->booking->room) {
                        $payment->booking->room->update(['status' => 'occupied']);
                    }
                    }
                }
            } elseif ($transactionStatus === 'pending') {
                $payment->update([
                    'midtrans_transaction_id' => $status->transaction_id ?? null,
                    'midtrans_status' => 'pending',
                    'payment_status' => 'pending',
                ]);
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
                $payment->update([
                    'midtrans_transaction_id' => $status->transaction_id ?? null,
                    'midtrans_status' => $transactionStatus,
                    'payment_status' => 'failed',
                    'verification_status' => 'rejected',
                ]);

                // Update booking jadi cancelled jika pembayaran gagal/expired
                if ($payment->booking) {
                    $payment->booking->update(['status' => 'cancelled']);
                    
                    // Kembalikan status kamar jadi available
                    if ($payment->booking->room) {
                        $payment->booking->room->update(['status' => 'available']);
                    }
                }
            }
        });

        return $status;
    }

    protected function applyStatusToRestaurantPayment(RestaurantOrderPayment $payment, object $status): object
    {
        $transactionStatus = $status->transaction_status ?? null;
        $fraudStatus = $status->fraud_status ?? null;

        if (in_array($transactionStatus, ['capture', 'settlement'], true)) {
            if ($fraudStatus === 'challenge') {
                $payment->update([
                    'midtrans_transaction_id' => $status->transaction_id ?? null,
                    'midtrans_status' => 'challenge',
                    'payment_status' => 'pending',
                    'verification_status' => 'pending',
                ]);
            } else {
                $payment->update([
                    'midtrans_transaction_id' => $status->transaction_id ?? null,
                    'midtrans_status' => $transactionStatus,
                    'payment_status' => 'completed',
                    'verification_status' => 'verified',
                    'verified_at' => $payment->verified_at ?? now(),
                    'midtrans_settlement_time' => $payment->midtrans_settlement_time ?? now(),
                ]);

                if ($payment->restaurantOrder) {
                    $payment->restaurantOrder->update(['status' => 'confirmed']);
                } else {
                    // Fallback: update langsung jika relasi gagal
                    \App\Models\RestaurantOrder::where('id', $payment->restaurant_order_id)->update(['status' => 'confirmed']);
                }
            }
        } elseif ($transactionStatus === 'pending') {
            $payment->update([
                'midtrans_transaction_id' => $status->transaction_id ?? null,
                'midtrans_status' => 'pending',
                'payment_status' => 'pending',
                'verification_status' => 'pending',
            ]);
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
            $payment->update([
                'midtrans_transaction_id' => $status->transaction_id ?? null,
                'midtrans_status' => $transactionStatus,
                'payment_status' => 'failed',
                'verification_status' => 'rejected',
            ]);
        }

        return $status;
    }
}
