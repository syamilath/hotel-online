<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use App\Services\MidtransPaymentSynchronizer;

class PaymentController extends Controller
{
    public function __construct(
        protected MidtransPaymentSynchronizer $paymentSynchronizer
    ) {
    }

    /**
     * Display all payments with filtering
     */
    public function index(Request $request)
    {
        $query = Payment::with('booking', 'booking.guest', 'bankAccount', 'verifiedByUser');

        // Filter by verification status
        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        $payments = $query->latest()->paginate(15);

        return view('be.payments.index', compact('payments'));
    }

    /**
     * Display payment details
     */
    public function show(Payment $payment)
    {
        if ($payment->payment_method === 'midtrans' && $payment->payment_status !== 'completed' && $payment->midtrans_order_id) {
            try {
                $this->paymentSynchronizer->syncBookingPayment($payment);
                $payment->refresh();
            } catch (\Exception $e) {
                report($e);
            }
        }

        $payment->load('booking', 'booking.guest', 'booking.room', 'booking.room.type', 'bankAccount', 'verifiedByUser');

        return view('be.payments.show', compact('payment'));
    }

    /**
     * Verify payment
     */
    public function verify(Payment $payment, Request $request)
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

        // Update booking status
        $booking = $payment->booking;
        $booking->update(['status' => 'confirmed']);

        // Update room status to occupied
        $room = $booking->room;
        $room->update(['status' => 'occupied']);

        return back()->with('success', 'Pembayaran berhasil diverifikasi! Booking telah dikonfirmasi.');
    }

    /**
     * Reject payment
     */
    public function reject(Payment $payment, Request $request)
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
