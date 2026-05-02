<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\RestaurantOrderPayment;
use Illuminate\Http\Request;
use Midtrans\Config;
use Illuminate\Support\Facades\Log;
use App\Services\MidtransPaymentSynchronizer;

class MidtransCallbackController extends Controller
{
    public function __construct(
        protected MidtransPaymentSynchronizer $paymentSynchronizer
    ) {
    }

    public function handle(Request $request)
    {
        // Setup Midtrans config
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');

        Log::info('Midtrans Callback Received', $request->all());

        try {
            $orderId = $request->input('order_id');
            
            if (!$orderId) {
                Log::error('Midtrans: Order ID not found');
                return response()->json(['status' => 'error', 'message' => 'Order ID tidak ditemukan'], 400);
            }

            $status = null;
            if ($request->filled('transaction_status')) {
                $status = (object) [
                    'order_id' => $orderId,
                    'transaction_id' => $request->input('transaction_id'),
                    'transaction_status' => $request->input('transaction_status'),
                    'fraud_status' => $request->input('fraud_status'),
                    'payment_type' => $request->input('payment_type'),
                ];
            } else {
                // Get transaction status from Midtrans
                $midtransService = new \App\Services\MidtransService();
                $status = $midtransService->getTransactionStatus($orderId);
            }
            
            // Extract entity ID from order_id (format: PREFIX-{id}-{timestamp})
            $orderIdParts = explode('-', $orderId);
            if (count($orderIdParts) < 2) {
                Log::error('Midtrans: Invalid order ID format', ['order_id' => $orderId]);
                return response()->json(['status' => 'error', 'message' => 'Format Order ID tidak valid'], 400);
            }
            
            $entityType = $orderIdParts[0];
            $entityId = (int) $orderIdParts[1];

            if ($entityType === 'RESTAURANT') {
                $payment = RestaurantOrderPayment::where('restaurant_order_id', $entityId)
                    ->where('payment_method', 'midtrans')
                    ->first();
            } else {
                $payment = Payment::where('booking_id', $entityId)
                    ->where('payment_method', 'midtrans')
                    ->first();
            }

            if (!$payment) {
                Log::warning('Midtrans: Payment record not found', ['entity_type' => $entityType, 'entity_id' => $entityId]);
                return response()->json(['status' => 'error', 'message' => 'Pembayaran tidak ditemukan'], 404);
            }

            $transactionStatus = $status->transaction_status;
            $fraudStatus = $status->fraud_status ?? null;

            Log::info('Transaction Status', [
                'transaction_id' => $status->transaction_id,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'order_id' => $orderId,
            ]);

            $payment->update([
                'midtrans_order_id' => $orderId,
            ]);

            Log::info('Before sync, payment:', $payment->fresh()->toArray());
            Log::info('Status object:', (array) $status);

            if ($entityType === 'RESTAURANT') {
                $this->paymentSynchronizer->syncRestaurantPayment($payment, $status);
            } else {
                $this->paymentSynchronizer->syncBookingPayment($payment, $status);
            }

            Log::info('After sync, payment:', $payment->fresh()->toArray());

            return response()->json(['status' => 'success'], 200);
        } catch (\Exception $e) {
            Log::error('Midtrans Callback Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
