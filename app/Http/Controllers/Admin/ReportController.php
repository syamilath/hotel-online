<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\RestaurantOrder;

class ReportController extends Controller
{
    public function transactions(Request $request)
    {
        // 1. Query Dasar dengan Eager Loading
        $bookingQuery = Booking::with(['guest', 'room', 'payment']);
        $restaurantQuery = RestaurantOrder::with(['user', 'details.menu', 'payment']);

        // 2. Filter tanggal mulai dan sampai
        if ($request->filled('date_from')) {
            $bookingQuery->whereDate('created_at', '>=', $request->date_from);
            $restaurantQuery->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $bookingQuery->whereDate('created_at', '<=', $request->date_to);
            $restaurantQuery->whereDate('created_at', '<=', $request->date_to);
        }

        $bookings = $bookingQuery->latest('created_at')->get();
        $restaurantOrders = $restaurantQuery->latest('created_at')->get();

        // 2a. Pilihan cetak terpisah
        $printType = $request->input('print_type', 'all');
        if (!in_array($printType, ['all', 'booking', 'restaurant'], true)) {
            $printType = 'all';
        }

        // 2b. Data analitik untuk laporan
        $menuStats = [];
        foreach ($restaurantOrders as $order) {
            $menuNamesInOrder = [];

            foreach ($order->details as $detail) {
                $menuName = $detail->menu->name ?? 'Menu Tidak Dikenal';
                $quantity = $detail->quantity ?? 0;

                $menuStats[$menuName]['quantity'] = ($menuStats[$menuName]['quantity'] ?? 0) + $quantity;
                if (!in_array($menuName, $menuNamesInOrder, true)) {
                    $menuStats[$menuName]['orders'] = ($menuStats[$menuName]['orders'] ?? 0) + 1;
                    $menuNamesInOrder[] = $menuName;
                }
            }
        }

        uasort($menuStats, function ($a, $b) {
            if ($a['orders'] === $b['orders']) {
                return $b['quantity'] <=> $a['quantity'];
            }
            return $b['orders'] <=> $a['orders'];
        });

        $summaryPopularMenu = null;
        if (!empty($menuStats)) {
            $topMenuName = array_key_first($menuStats);
            $summaryPopularMenu = [
                'name' => $topMenuName,
                'order_count' => $menuStats[$topMenuName]['orders'],
                'quantity' => $menuStats[$topMenuName]['quantity'],
            ];
        }

        $roomTypeCounts = [];
        foreach ($bookings as $booking) {
            $roomTypeName = $booking->room?->type?->name;
            if ($roomTypeName) {
                $roomTypeCounts[$roomTypeName] = ($roomTypeCounts[$roomTypeName] ?? 0) + 1;
            }
        }
        arsort($roomTypeCounts);
        $summaryPopularRoomType = null;
        if (!empty($roomTypeCounts)) {
            $summaryPopularRoomType = [
                'name' => array_key_first($roomTypeCounts),
                'count' => reset($roomTypeCounts),
            ];
        }

        // 3. Mapping Data Booking
        $bookingTransactions = $bookings->map(function ($booking) {
            return (object)[
                'source' => 'booking',
                'id' => $booking->id,
                'customer_name' => $booking->guest->name ?? 'Guest',
                'customer_email' => $booking->guest->email ?? '-',
                'item' => $booking->room ? $booking->room->room_number .' ('. ($booking->room->type->name ?? '-') .')' : '-',
                'period' => $booking->check_in->format('d M Y') .' - '. $booking->check_out->format('d M Y'),
                'status' => $booking->status,
                'payment_method' => $booking->payment->payment_method ?? '-',
                'payment_status' => $booking->payment->payment_status ?? 'pending',
                'amount' => $booking->payment ? $booking->payment->amount : $booking->total_price,
                'date' => $booking->created_at,
            ];
        });

        // 4. Mapping Data Restoran (Perbaikan Payment Method & Status)
        $restaurantTransactions = $restaurantOrders->map(function ($order) {
            $items = $order->details->map(function ($detail) {
                return ($detail->menu->name ?? 'Menu') . ' x ' . $detail->quantity;
            })->implode(', ');

            return (object)[
                'source' => 'restaurant',
                'id' => $order->id,
                'customer_name' => $order->user->name ?? 'Customer',
                'customer_email' => $order->user->email ?? '-',
                'item' => $items ?: '-',
                'period' => '-',
                'status' => $order->status,
                'payment_method' => $order->payment->payment_method ?? 'cash',
                'payment_status' => $order->payment->payment_status
                    ?? ($order->status === 'confirmed' ? 'completed' : ($order->status === 'cancelled' ? 'failed' : 'pending')),
                'amount' => $order->payment->amount ?? $order->total_price,
                'date' => $order->created_at,
            ];
        });

        // 5. Gabungkan dan Urutkan
        $transactions = collect($bookingTransactions)
            ->concat($restaurantTransactions)
            ->sortByDesc('date')
            ->values();

        // Filter untuk print mode yang dipilih.
        $displayTransactions = match ($printType) {
            'booking' => $transactions->where('source', 'booking')->values(),
            'restaurant' => $transactions->where('source', 'restaurant')->values(),
            default => $transactions,
        };

        // 6. Kalkulasi Summary & Revenue Hari Ini
        $byTransactionType = [];
        $byStatus = [];
        $byPaymentStatus = [];
        $todayRevenue = 0;

        foreach ($displayTransactions as $transaction) {
            // Grouping counts
            $byTransactionType[$transaction->source] = ($byTransactionType[$transaction->source] ?? 0) + 1;
            $byStatus[$transaction->status] = ($byStatus[$transaction->status] ?? 0) + 1;
            $byPaymentStatus[$transaction->payment_status] = ($byPaymentStatus[$transaction->payment_status] ?? 0) + 1;

            // Hitung Revenue Hari Ini (Hanya yang statusnya sukses/paid)
            if ($transaction->date->isToday() && in_array($transaction->payment_status, ['completed', 'confirmed', 'checked_in', 'checked_out'])) {
                $todayRevenue += $transaction->amount;
            }
        }

        $summary = [
            'display_total_transactions' => $displayTransactions->count(),
            'display_total_revenue' => $displayTransactions->sum('amount'),
            'total_booking' => $bookingTransactions->count(),
            'total_restaurant' => $restaurantTransactions->count(),
            'today_revenue' => $todayRevenue,
            'total_cancelled' => ($byStatus['cancelled'] ?? 0),
            'by_transaction_type' => $byTransactionType,
            'by_status' => $byStatus,
            'by_payment_status' => $byPaymentStatus,
            'popular_menu' => $printType === 'booking' ? null : $summaryPopularMenu,
            'popular_room_type' => $printType === 'restaurant' ? null : $summaryPopularRoomType,
            'print_type' => $printType,
        ];

        return view('be.reports.transactions', compact('transactions', 'summary', 'displayTransactions'));
    }
}
