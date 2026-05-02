<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantOrderPayment;
use App\Models\RestaurantOrder;
use Illuminate\Http\Request;
use App\Services\MidtransPaymentSynchronizer;

class RestaurantOrderPaymentController extends Controller
{
    public function __construct(
        protected MidtransPaymentSynchronizer $paymentSynchronizer
    ) {
    }

    /**
     * Display all restaurant order payments with filtering
     */
    public function index(Request $request)
    {
        $query = RestaurantOrderPayment::with('restaurantOrder', 'restaurantOrder.user', 'bankAccount', 'verifiedByUser');

        // Filter by verification status
        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        $payments = $query->latest()->paginate(15);

        return view('be.restaurant-order-payments.index', compact('payments'));
    }

    /**
     * Display payment details
     */
    public function show(RestaurantOrderPayment $payment)
    {
        if ($payment->payment_method === 'midtrans' && $payment->payment_status !== 'completed' && $payment->midtrans_order_id) {
            try {
                $this->paymentSynchronizer->syncRestaurantPayment($payment);
                $payment->refresh();
            } catch (\Exception $e) {
                report($e);
            }
        }

        $payment->load('restaurantOrder', 'restaurantOrder.user', 'bankAccount', 'verifiedByUser');

        return view('be.restaurant-order-payments.show', compact('payment'));
    }

    /**
     * Verify payment
     */
    public function verify(RestaurantOrderPayment $payment, Request $request)
    {
        if (!$payment->isPending()) {
            return back()->with('warning', 'Pembayaran sudah diverifikasi sebelumnya');
        }

        $validated = $request->validate([
            'note' => 'nullable|string',
        ]);

        // Update payment
        $payment->update([
            'verification_status' => 'verified',
            'verification_note' => $validated['note'] ?? null,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
            'payment_status' => 'completed',
        ]);

        // Update order status
        $order = $payment->restaurantOrder;
        $order->update(['status' => 'confirmed']);

        return back()->with('success', 'Pembayaran berhasil diverifikasi! Order telah dikonfirmasi.');
    }

    /**
     * Reject payment
     */
    public function reject(RestaurantOrderPayment $payment, Request $request)
    {
        if (!$payment->isPending()) {
            return back()->with('warning', 'Pembayaran sudah diverifikasi sebelumnya');
        }

        $validated = $request->validate([
            'reason' => 'required|string|min:10',
        ]);

        // Update payment
        $payment->update([
            'verification_status' => 'rejected',
            'verification_note' => $validated['reason'],
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Pembayaran ditolak. User dapat mengunggah ulang bukti transfer.');
    }
}
