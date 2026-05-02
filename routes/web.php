<?php

use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\RestaurantOrderPaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\RestaurantMenuController;
use App\Http\Controllers\Admin\RestaurantOrderController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BookingProofController;
use App\Http\Controllers\OwnerController;
use Illuminate\Support\Facades\Route;

// DEBUG ROUTE - Test night calculation (Remove after testing)
Route::get('/debug/nights', function () {
    $checkIn = '2026-04-15';
    $checkOut = '2026-04-28';
    
    try {
        $checkInDate = \Carbon\Carbon::createFromFormat('Y-m-d', $checkIn)->startOfDay();
        $checkOutDate = \Carbon\Carbon::createFromFormat('Y-m-d', $checkOut)->startOfDay();
        
        $nights_diffInDays = $checkOutDate->diffInDays($checkInDate);
        $diff_obj = $checkOutDate->diff($checkInDate);
        $nights_diff = $diff_obj->days;
        
        return response()->json([
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'checkInDate_parsed' => $checkInDate->format('Y-m-d H:i:s'),
            'checkOutDate_parsed' => $checkOutDate->format('Y-m-d H:i:s'),
            'checkInDate_timestamp' => $checkInDate->timestamp,
            'checkOutDate_timestamp' => $checkOutDate->timestamp,
            'timestamp_diff_seconds' => ($checkOutDate->timestamp - $checkInDate->timestamp),
            'nights_diffInDays' => $nights_diffInDays,
            'nights_diff_method' => $nights_diff,
            'expected_nights' => 13,
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// DEBUG: Show payment details by booking ID
Route::get('/debug/payment/{booking}', function (\App\Models\Booking $booking) {
    $payment = $booking->payment;
    return response()->json([
        'booking_id' => $booking->id,
        'booking_status' => $booking->status,
        'room_id' => $booking->room_id,
        'room_status' => $booking->room?->status,
        'payment_id' => $payment?->id,
        'payment_method' => $payment?->payment_method,
        'payment_status' => $payment?->payment_status,
        'midtrans_order_id' => $payment?->midtrans_order_id,
        'midtrans_transaction_id' => $payment?->midtrans_transaction_id,
        'midtrans_status' => $payment?->midtrans_status,
        'verification_status' => $payment?->verification_status,
        'verified_at' => $payment?->verified_at,
        'midtrans_settlement_time' => $payment?->midtrans_settlement_time,
    ]);
});

// DEBUG: Show restaurant order payment details
Route::get('/debug/restaurant-payment/{order}', function (\App\Models\RestaurantOrder $order) {
    $payment = $order->payment;
    return response()->json([
        'restaurant_order_id' => $order->id,
        'order_status' => $order->status,
        'payment_id' => $payment?->id,
        'payment_method' => $payment?->payment_method,
        'payment_status' => $payment?->payment_status,
        'midtrans_order_id' => $payment?->midtrans_order_id,
        'midtrans_transaction_id' => $payment?->midtrans_transaction_id,
        'midtrans_status' => $payment?->midtrans_status,
        'verification_status' => $payment?->verification_status,
        'verified_at' => $payment?->verified_at,
        'midtrans_settlement_time' => $payment?->midtrans_settlement_time,
    ]);
});

// DEBUG: Show recent logs (last 50 lines)
Route::get('/debug/logs', function () {
    $logFile = storage_path('logs/laravel.log');
    if (!file_exists($logFile)) {
        return response()->json(['error' => 'Log file not found']);
    }
    
    $lines = file($logFile);
    $recent = array_slice($lines, -50);
    
    return response()->json([
        'log_lines_count' => count($lines),
        'last_50_lines' => $recent,
    ]);
});

Route::get('/', function () {
    $rooms = \App\Models\Room::with('type')
        ->where('status', 'available')
        ->get();
    $menus = \App\Models\RestaurantMenu::where('status', 'available')->get();
    return view('fe.home', compact('rooms', 'menus'));
})->name('home');

Route::get('/rooms/search', [\App\Http\Controllers\Frontend\RoomController::class, 'search'])->name('rooms.search');

Route::get('/rooms/{room}', [\App\Http\Controllers\Frontend\RoomController::class, 'show'])->name('room.show');

Route::get('/rooms/{room}/payment', [\App\Http\Controllers\Frontend\RoomController::class, 'payment'])->name('room.payment');

// Restaurant Routes
Route::get('/restaurant', [\App\Http\Controllers\Frontend\RestaurantController::class, 'index'])->name('restaurant.index');
Route::get('/restaurant-redirect', function () {
    return redirect('/#restaurant');
});

// Frontend Payment Routes (Requires Authentication)
Route::middleware(['auth'])->group(function () {
    Route::post('/payment', [\App\Http\Controllers\Frontend\RoomController::class, 'storePayment'])->name('payment.store');
    Route::get('/booking/{booking}/confirmation', [\App\Http\Controllers\Frontend\RoomController::class, 'bookingConfirmation'])->name('booking.confirmation');
    
    // Restaurant Checkout & Order Routes
    Route::get('/restaurant/checkout', [\App\Http\Controllers\Frontend\RestaurantController::class, 'checkout'])->name('restaurant.checkout');
    Route::post('/restaurant/checkout', [\App\Http\Controllers\Frontend\RestaurantController::class, 'checkoutProcess'])->name('restaurant.checkout.process');
    Route::get('/restaurant/order/{order}/confirmation', [\App\Http\Controllers\Frontend\RestaurantController::class, 'orderConfirmation'])->name('restaurant.order.confirmation');
    Route::post('/restaurant/order', [\App\Http\Controllers\Frontend\RestaurantController::class, 'createOrder'])->name('restaurant.order.create');
    Route::get('/restaurant/orders', [\App\Http\Controllers\Frontend\RestaurantController::class, 'myOrders'])->name('restaurant.orders');
    Route::get('/restaurant/order/{order}', [\App\Http\Controllers\Frontend\RestaurantController::class, 'orderDetail'])->name('restaurant.order.detail');
    Route::post('/restaurant/order/{order}/cancel', [\App\Http\Controllers\Frontend\RestaurantController::class, 'cancelOrder'])->name('restaurant.order.cancel');
    Route::get('/api/restaurant/order/{order}', [\App\Http\Controllers\Frontend\RestaurantController::class, 'getOrder'])->name('api.restaurant.order');
});

// Restaurant show page (without auth) - DEFINE LAST
Route::get('/restaurant/{menu}', [\App\Http\Controllers\Frontend\RestaurantController::class, 'show'])->name('restaurant.show');

// ── 

// ADMIN ROUTES (Manajemen Backoffice) ──
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('be.welcome-admin');
    })->name('admin.dashboard');

    Route::resource('rooms', RoomController::class)->names([
        'index' => 'rooms.index',
        'create' => 'rooms.create',
        'store' => 'rooms.store',
        'show' => 'rooms.show',
        'edit' => 'rooms.edit',
        'update' => 'rooms.update',
        'destroy' => 'rooms.destroy',
    ]);

    Route::resource('room-types', RoomTypeController::class)->names([
        'index' => 'room-types.index',
        'create' => 'room-types.create',
        'store' => 'room-types.store',
        'edit' => 'room-types.edit',
        'update' => 'room-types.update',
        'destroy' => 'room-types.destroy',
    ]);

    Route::resource('restaurant-menus', RestaurantMenuController::class)->names([
        'index' => 'restaurant-menus.index',
        'create' => 'restaurant-menus.create',
        'store' => 'restaurant-menus.store',
        'edit' => 'restaurant-menus.edit',
        'update' => 'restaurant-menus.update',
        'destroy' => 'restaurant-menus.destroy',
    ]);

    Route::resource('restaurant-orders', RestaurantOrderController::class)->names([
        'index' => 'restaurant-orders.index',
        'create' => 'restaurant-orders.create',
        'store' => 'restaurant-orders.store',
        'show' => 'restaurant-orders.show',
        'edit' => 'restaurant-orders.edit',
        'update' => 'restaurant-orders.update',
        'destroy' => 'restaurant-orders.destroy',
    ]);

    Route::resource('bookings', BookingController::class)->names([
        'index' => 'bookings.index',
        'create' => 'bookings.create',
        'store' => 'bookings.store',
        'show' => 'bookings.show',
        'edit' => 'bookings.edit',
        'update' => 'bookings.update',
        'destroy' => 'bookings.destroy',
    ]);

    // Payment Verification Routes
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::get('/{payment}', [PaymentController::class, 'show'])->name('show');
        Route::post('/{payment}/verify', [PaymentController::class, 'verify'])->name('verify');
        Route::post('/{payment}/reject', [PaymentController::class, 'reject'])->name('reject');
    });

    // Restaurant Order Payment Verification Routes
    Route::prefix('restaurant-order-payments')->name('restaurant-order-payments.')->group(function () {
        Route::get('/', [RestaurantOrderPaymentController::class, 'index'])->name('index');
        Route::get('/{payment}', [RestaurantOrderPaymentController::class, 'show'])->name('show');
        Route::post('/{payment}/verify', [RestaurantOrderPaymentController::class, 'verify'])->name('verify');
        Route::post('/{payment}/reject', [RestaurantOrderPaymentController::class, 'reject'])->name('reject');
    });

    Route::resource('users', UserController::class)->names([
        'index' => 'users.index',
        'create' => 'users.create',
        'store' => 'users.store',
        'edit' => 'users.edit',
        'update' => 'users.update',
        'destroy' => 'users.destroy',
    ]);
});

// ── OWNER ROUTES (Dashboard & Laporan Keuangan) ──
Route::middleware(['auth', 'verified', 'role:owner'])->prefix('owner')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('owner.dashboard');

    Route::get('reports/transactions', [\App\Http\Controllers\Admin\ReportController::class, 'transactions'])
        ->name('reports.transactions');
});

// ── USER ROUTES (For logged in users) ──
Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\Frontend\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\Frontend\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/my-bookings', [\App\Http\Controllers\Frontend\ProfileController::class, 'bookings'])->name('my-bookings');
});



// ── MIDTRANS CALLBACK (No auth required) ──
Route::post('/midtrans/callback', [\App\Http\Controllers\Admin\MidtransCallbackController::class, 'handle'])->name('midtrans.callback');

// Route download bukti pemesanan hotel
Route::get('/booking/{booking}/download-proof', [BookingProofController::class, 'downloadBooking'])->name('booking.download-proof');
// Route download bukti pemesanan restoran
Route::get('/restaurant/order/{order}/download-proof', [BookingProofController::class, 'downloadRestaurant'])->name('restaurant.download-proof');

require __DIR__.'/auth.php';
