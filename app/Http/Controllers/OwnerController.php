<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\RestaurantMenu;
use App\Models\RestaurantOrder;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function dashboard(Request $request)
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = $validated['month'] ?? now()->format('Y-m');
        
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        $selectedMonthLabel = $startDate->translatedFormat('F Y');
        
        // Room Statistics
        $totalRooms = Room::count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();
        $roomTypes = RoomType::count();
        $occupiedRooms = Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->whereDate('check_in', '<=', $endDate->toDateString())
            ->whereDate('check_out', '>', $startDate->toDateString())
            ->distinct('room_id')
            ->count('room_id');
        $availableRooms = max(0, $totalRooms - $occupiedRooms - $maintenanceRooms);
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;

        // Restaurant Statistics
        $totalMenus = RestaurantMenu::count();
        $activeMenus = RestaurantMenu::where('status', 'available')->count();
        
        // Orders filtered by selected month
        $restaurantOrders = RestaurantOrder::whereBetween('created_at', [$startDate, $endDate])->count();
        $restaurantPending = RestaurantOrder::whereBetween('created_at', [$startDate, $endDate])->where('status', 'pending')->count();
        $restaurantCompleted = RestaurantOrder::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['confirmed', 'paid'])
            ->count();
        
        // Bookings filtered by selected month
        $totalBookings = Booking::whereBetween('created_at', [$startDate, $endDate])->count();
        $bookingPending = Booking::whereBetween('created_at', [$startDate, $endDate])->where('status', 'pending')->count();
        $bookingCompleted = Booking::whereBetween('created_at', [$startDate, $endDate])->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])->count();

        // Revenue calculations
        $bookings = Booking::with('payment')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest('created_at')
            ->get();
        $restaurantOrdersCollection = RestaurantOrder::with('payment')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest('created_at')
            ->get();
        
        $paidBookings = $bookings->filter(function ($booking) {
            return in_array($booking->status, ['confirmed', 'checked_in', 'checked_out'])
                || $booking->payment?->payment_status === 'completed';
        });
        $paidRestaurantOrders = $restaurantOrdersCollection->filter(function ($order) {
            return in_array($order->status, ['confirmed', 'paid'])
                || $order->payment?->payment_status === 'completed';
        });

        $bookingTotal = $paidBookings->sum(function ($booking) {
            return $booking->payment ? $booking->payment->amount : $booking->total_price;
        });
        $restaurantTotal = $paidRestaurantOrders->sum(function ($order) {
            return $order->payment ? $order->payment->amount : $order->total_price;
        });
        $totalRevenue = $bookingTotal + $restaurantTotal;

        // Total Orders & Status
        $totalOrders = $restaurantOrders + $totalBookings;
        $totalPending = $restaurantPending + $bookingPending;
        $totalCompleted = $restaurantCompleted + $bookingCompleted;
        $selectedMonthOrders = $totalOrders;

        $recentBookings = Booking::with(['guest', 'room'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->take(5)
            ->get();

        $monthlyProfitLabels = [];
        $monthlyProfitData = [];
        $selectedYear = $startDate->year;

        for ($monthNumber = 1; $monthNumber <= 12; $monthNumber++) {
            $monthStart = Carbon::create($selectedYear, $monthNumber, 1)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            $monthBookings = Booking::with('payment')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->where(function ($query) {
                    $query
                        ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
                        ->orWhereHas('payment', function ($query) {
                            $query->where('payment_status', 'completed');
                        });
                })
                ->get();

            $monthRestaurantOrders = RestaurantOrder::with('payment')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->where(function ($query) {
                    $query
                        ->whereIn('status', ['confirmed', 'paid'])
                        ->orWhereHas('payment', function ($query) {
                            $query->where('payment_status', 'completed');
                        });
                })
                ->get();

            $monthlyProfitLabels[] = $monthStart->translatedFormat('M');
            $monthlyProfitData[] = (float) (
                $monthBookings->sum(function ($booking) {
                    return $booking->payment ? $booking->payment->amount : $booking->total_price;
                }) +
                $monthRestaurantOrders->sum(function ($order) {
                    return $order->payment ? $order->payment->amount : $order->total_price;
                })
            );
        }

        return view('be.welcome-owner', compact(
            'totalRooms', 'availableRooms', 'occupiedRooms', 'maintenanceRooms',
            'roomTypes', 'occupancyRate',
            'totalMenus', 'activeMenus',
            'restaurantOrders', 'restaurantPending', 'restaurantCompleted',
            'totalBookings', 'bookingPending', 'bookingCompleted',
            'bookingTotal', 'restaurantTotal', 'totalRevenue',
            'totalOrders', 'totalPending', 'totalCompleted',
            'selectedMonthOrders', 'selectedMonthLabel',
            'monthlyProfitLabels', 'monthlyProfitData', 'selectedYear',
            'recentBookings',
            'month'
        ));
    }
}
