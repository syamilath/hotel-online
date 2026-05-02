<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Create Snap payment token
     */
    public function createPaymentToken($booking, $user, array $options = [])
    {
        $orderPrefix = $options['order_prefix'] ?? 'BOOKING';
        $itemId = $options['item_id'] ?? ('ROOM-' . ($booking->room_id ?? $booking->id));
        $itemName = $options['item_name']
            ?? (($booking->room->type->name ?? 'Pembayaran') . ' - ' . ($booking->nights ?? 1) . ' malam');
        $quantity = (int) ($options['quantity'] ?? ($booking->nights ?? 1));
        $finishUrl = $options['finish_url'] ?? (config('app.url') . '/booking/' . $booking->id . '/confirmation');
        $errorUrl = $options['error_url'] ?? (config('app.url') . '/rooms/' . ($booking->room_id ?? $booking->id));
        $pendingUrl = $options['pending_url'] ?? $finishUrl;

        $transactionDetails = [
            'order_id' => $orderPrefix . '-' . $booking->id . '-' . time(),
            'gross_amount' => (int) $booking->total_price,
        ];
        $orderId = $transactionDetails['order_id'];

        $customerDetails = [
            'first_name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? '',
            'billing_address' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
        ];

        $itemDetails = [
            [
                'id' => $itemId,
                // Keep item_details consistent with gross_amount (avoid double multiplication).
                'price' => (int) $booking->total_price,
                'quantity' => 1,
                'name' => $itemName,
            ],
        ];

        $params = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
            'item_details' => $itemDetails,
            'callbacks' => [
                'finish' => $finishUrl,
                'error' => $errorUrl,
                'pending' => $pendingUrl,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return [
                'snapToken' => $snapToken,
                'order_id' => $orderId,
            ];
        } catch (\Exception $e) {
            throw new \Exception('Gagal membuat token Midtrans: ' . $e->getMessage());
        }
    }

    /**
     * Get transaction status from Midtrans
     *
     * @return object
     */
    public function getTransactionStatus($orderId): object
    {
        try {
            return (object) json_decode(json_encode(Transaction::status($orderId)));
        } catch (\Exception $e) {
            throw new \Exception('Gagal mengambil status transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Check if transaction is success
     */
    public function isTransactionSuccess($transactionStatus)
    {
        return in_array($transactionStatus, ['capture', 'settlement']);
    }

    /**
     * Check if transaction is pending
     */
    public function isTransactionPending($transactionStatus)
    {
        return $transactionStatus === 'pending';
    }

    /**
     * Check if transaction is failed
     */
    public function isTransactionFailed($transactionStatus)
    {
        return in_array($transactionStatus, ['deny', 'cancel', 'expire']);
    }
}
