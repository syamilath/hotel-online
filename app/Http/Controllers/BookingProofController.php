<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\RestaurantOrder;

class BookingProofController extends Controller
{
    public function downloadBooking($bookingId)
    {
        $booking = Booking::with(['guest', 'room.type'])->findOrFail($bookingId);
        return view('fe.booking-proof', compact('booking'));
    }

    public function downloadRestaurant($orderId)
    {
        $order = RestaurantOrder::with(['user', 'details.menu'])->findOrFail($orderId);
        return view('fe.restaurant-proof', compact('order'));
    }
}
