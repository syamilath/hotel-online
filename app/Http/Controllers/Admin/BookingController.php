<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Services\MidtransPaymentSynchronizer;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function __construct(
        protected MidtransPaymentSynchronizer $paymentSynchronizer
    ) {
    }

  public function index()
{
    // 1. Ambil semua booking yang statusnya masih pending dan pakai midtrans
    $pendingBookings = Booking::where('status', 'pending')
        ->whereHas('payment', function($q) {
            $q->where('payment_method', 'midtrans')->whereNotNull('midtrans_order_id');
        })
        ->with('payment')
        ->get();

    // 2. Sinkronkan status mereka ke Midtrans
    foreach ($pendingBookings as $booking) {
        try {
            $this->paymentSynchronizer->syncBookingPayment($booking->payment);
        } catch (\Exception $e) {
            Log::error("Gagal sinkron status booking #{$booking->id}: " . $e->getMessage());
        }
    }

    // 3. Tampilkan data yang sudah terupdate
    $bookings = Booking::with(['guest', 'room'])->latest()->get();
    
    return view('be.bookings.index', compact('bookings'));
}

    public function create()
    {
        $guests = User::orderBy('name')->get();
        $rooms = Room::orderBy('room_number')->get();

        return view('be.bookings.create', compact('guests', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
        ]);

        $booking = Booking::create($request->only(['guest_id', 'room_id', 'check_in', 'check_out', 'total_price', 'status']));
        
        // Update room status based on booking status
        $room = Room::find($request->room_id);
        if ($booking->status === 'confirmed' || $booking->status === 'checked_in') {
            $room->update(['status' => 'occupied']);
        }

        return redirect()->route('bookings.index')->with('success', 'Pesanan kamar berhasil ditambahkan.');
    }

    public function show(Booking $booking)
    {
        $booking->load(['guest', 'room', 'payment']);

        \Illuminate\Support\Facades\Log::info('Admin booking detail accessed', [
            'booking_id' => $booking->id,
            'payment_method' => $booking->payment?->payment_method,
            'midtrans_order_id' => $booking->payment?->midtrans_order_id,
            'midtrans_status' => $booking->payment?->midtrans_status,
        ]);

        if ($booking->payment && $booking->payment->payment_method === 'midtrans' && $booking->payment->payment_status !== 'completed' && $booking->payment->midtrans_order_id) {
            try {
                \Illuminate\Support\Facades\Log::info('Attempting to refresh Midtrans status from Midtrans server', [
                    'booking_id' => $booking->id,
                    'midtrans_order_id' => $booking->payment->midtrans_order_id,
                ]);

                $transaction = $this->paymentSynchronizer->syncBookingPayment($booking->payment);
                
                \Illuminate\Support\Facades\Log::info('Midtrans transaction retrieved', [
                    'booking_id' => $booking->id,
                    'transaction_status' => $transaction->transaction_status ?? null,
                    'fraud_status' => $transaction->fraud_status ?? null,
                ]);
            } catch (\Exception $e) {
                // If Midtrans is unreachable, keep current state and show what is available
                \Illuminate\Support\Facades\Log::warning('Admin booking show failed to refresh Midtrans status', [
                    'booking_id' => $booking->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }

            $booking->refresh();
            $booking->load(['guest', 'room', 'payment']);
        }

        return view('be.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $guests = User::orderBy('name')->get();
        $rooms = Room::orderBy('room_number')->get();

        return view('be.bookings.edit', compact('booking', 'guests', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'guest_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
        ]);

        $oldStatus = $booking->status;
        $newStatus = $request->status;
        $room = Room::find($request->room_id);

        $booking->update($request->only(['guest_id', 'room_id', 'check_in', 'check_out', 'total_price', 'status']));
        
        // Update room status based on new booking status
        if ($newStatus === 'confirmed' || $newStatus === 'checked_in') {
            $room->update(['status' => 'occupied']);
        } elseif ($newStatus === 'checked_out' || $newStatus === 'cancelled') {
            // Check if there are other confirmed/checked-in bookings for this room
            $activeBookings = Booking::where('room_id', $room->id)
                ->where('id', '!=', $booking->id)
                ->whereIn('status', ['confirmed', 'checked_in'])
                ->count();
            
            if ($activeBookings === 0) {
                $room->update(['status' => 'available']);
            }
        }

        return redirect()->route('bookings.index')->with('success', 'Pesanan kamar berhasil diupdate.');
    }

    public function destroy(Booking $booking)
    {
        $room = Room::find($booking->room_id);
        
        $booking->delete();
        
        // Check if there are other confirmed/checked-in bookings for this room
        $activeBookings = Booking::where('room_id', $room->id)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->count();
        
        if ($activeBookings === 0) {
            $room->update(['status' => 'available']);
        }
        
        return redirect()->route('bookings.index')->with('success', 'Pesanan kamar berhasil dihapus.');
    }
}

    