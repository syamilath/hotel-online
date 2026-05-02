<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\RestaurantOrder;
use App\Models\Room;
use App\Models\User;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        // Room stats
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;

        // Booking stats
        $totalBookings = Booking::count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $bookingRevenue = Booking::sum('total_price');
        $paidBookings = Payment::where('payment_status', 'completed')->count();

        // Restaurant stats
        $totalRestaurantOrders = RestaurantOrder::count();
        $paidOrders = RestaurantOrder::where('status', 'confirmed')->count();
        $restaurantRevenue = RestaurantOrder::sum('total_price');

        // Total stats
        $totalOrders = $totalBookings + $totalRestaurantOrders;
        $totalRevenue = $bookingRevenue + $restaurantRevenue;
        $totalUsers = User::count();
        $approvedOrders = $confirmedBookings + $paidOrders;

        // Recent transactions (last 5)
        $recentBookings = Booking::with(['guest', 'room', 'payment'])->latest()->take(5)->get();
        $recentOrders = RestaurantOrder::with(['user', 'details.menu'])->latest()->take(5)->get();

        $recentTransactions = [];
        foreach ($recentBookings as $booking) {
            $recentTransactions[] = (object) [
                'id' => 'BK-' . $booking->id,
                'type' => 'Booking',
                'customer' => $booking->guest->name,
                'amount' => $booking->payment->amount ?? $booking->total_price,
                'status' => $booking->payment->payment_status ?? 'pending',
                'date' => $booking->created_at->format('d.m.Y'),
            ];
        }
        foreach ($recentOrders as $order) {
            $recentTransactions[] = (object) [
                'id' => 'RO-' . $order->id,
                'type' => 'Restaurant',
                'customer' => $order->user->name,
                'amount' => $order->total_price,
                'status' => $order->status,
                'date' => $order->created_at->format('d.m.Y'),
            ];
        }
        $recentTransactions = collect($recentTransactions)->sortByDesc(function ($tx) {
            return strtotime(str_replace('.', '-', $tx->date));
        })->take(8)->values();

        // Monthly revenue
        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $booking_revenue = Booking::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('total_price');
            $restaurant_revenue = RestaurantOrder::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('total_price');
            $monthlyRevenue[] = $booking_revenue + $restaurant_revenue;
        }

        return view('dashboard', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'occupancyRate',
            'totalOrders',
            'approvedOrders',
            'totalUsers',
            'totalRevenue',
            'totalBookings',
            'confirmedBookings',
            'bookingRevenue',
            'totalRestaurantOrders',
            'paidOrders',
            'restaurantRevenue',
            'recentTransactions',
            'monthlyRevenue'
        ));
    }
}
