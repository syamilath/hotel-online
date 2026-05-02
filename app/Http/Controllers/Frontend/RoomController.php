<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\BankAccount;
use App\Models\RestaurantMenu;
use App\Models\RestaurantOrder;
use App\Models\RestaurantOrderDetail;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Services\MidtransPaymentSynchronizer;
 

class RoomController extends Controller
{
    public function __construct(
        protected MidtransPaymentSynchronizer $paymentSynchronizer
    ) {
    }

    /**
     * Display room details
     */
    public function show(Room $room)
    {
        $room->load('type');
        $restaurantMenus = RestaurantMenu::where('status', 'available')
            ->orderBy('name')
            ->limit(8)
            ->get();
        $relatedRooms = Room::where('room_type_id', $room->room_type_id)
            ->where('id', '!=', $room->id)
            ->limit(3)
            ->get();
        
        return view('fe.rooms.show', compact('room', 'relatedRooms', 'restaurantMenus'));
    }

    /**
     * Search and filter rooms (groupd by room type with availability count)
     */
    public function search(Request $request)
    {
        // Get room types with available count
        $roomTypes = \App\Models\RoomType::with('rooms')
            ->whereHas('rooms', function ($q) {
                $q->where('status', 'available');
            })
            ->get()
            ->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'price' => $type->price,
                    'description' => $type->description,
                    'image' => $type->image,
                    'available_count' => $type->rooms()->where('status', 'available')->count(),
                    'first_room' => $type->rooms()->where('status', 'available')->first(),
                ];
            });

        // Filter by location (room type name)
        if ($request->filled('location')) {
            $roomTypes = $roomTypes->filter(function ($type) use ($request) {
                return stripos($type['name'], $request->location) !== false;
            });
        }

        // Convert to collection for pagination
        $roomTypes = collect($roomTypes);
        $page = $request->get('page', 1);
        $perPage = 9;
        $total = $roomTypes->count();
        
        // Create paginated results using LengthAwarePaginator
        $items = $roomTypes->forPage($page, $perPage)->values()->toArray();
        $paginatedRooms = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        if ($request->ajax()) {
            return response()->json([
                'html' => view('fe.rooms.search', ['rooms' => $paginatedRooms])->render(),
                'total' => $total,
            ]);
        }

        return view('fe.rooms.search', ['rooms' => $paginatedRooms]);
    }

    /**
     * Show payment page
     */
    public function payment(Room $room, Request $request)
    {
        // Log all incoming request data
        Log::info('=== PAYMENT PAGE REQUEST ===', [
            'all_params' => $request->all(),
            'query_string' => $request->getQueryString(),
            'url' => $request->fullUrl(),
            'room_id' => $room->id,
            'room_number' => $room->room_number,
        ]);
        
        // Redirect to login if not authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('message', 'Silakan login terlebih dahulu untuk melanjutkan pemesanan');
        }

        $checkIn = $request->check_in;
        $checkOut = $request->check_out;
        
        // Validate dates
        if (!$checkIn || !$checkOut) {
            Log::warning('Missing dates in payment request', [
                'checkIn' => $checkIn,
                'checkOut' => $checkOut,
            ]);
            return back()->with('error', 'Silakan pilih tanggal check-in dan check-out');
        }

        // Calculate nights and total price
        try {
            $checkInDate = \Carbon\Carbon::createFromFormat('Y-m-d', $checkIn)->startOfDay();
            $checkOutDate = \Carbon\Carbon::createFromFormat('Y-m-d', $checkOut)->startOfDay();
        } catch (\Exception $e) {
            // Fallback to parse if format doesn't match
            try {
                $checkInDate = \Carbon\Carbon::parse($checkIn)->startOfDay();
                $checkOutDate = \Carbon\Carbon::parse($checkOut)->startOfDay();
            } catch (\Exception $e2) {
                return back()->with('error', 'Format tanggal tidak valid: ' . $e2->getMessage());
            }
        }
        
        // Calculate nights using multiple methods
       $nights = $checkInDate->diffInDays($checkOutDate); 
        
        // Fallback: use diff().days if diffInDays seems wrong
        $diff_obj = $checkOutDate->diff($checkInDate);
        $nights_diff = $diff_obj->days;
        
        // Debug logging - very detailed
        Log::info('Night Calculation Debug', [
            'raw_checkIn' => $checkIn,
            'raw_checkOut' => $checkOut,
            'checkInDate_parsed' => $checkInDate->format('Y-m-d H:i:s'),
            'checkOutDate_parsed' => $checkOutDate->format('Y-m-d H:i:s'),
            'checkInDate_timestamp' => $checkInDate->timestamp,
            'checkOutDate_timestamp' => $checkOutDate->timestamp,
            'timestamp_diff_seconds' => ($checkOutDate->timestamp - $checkInDate->timestamp),
            'nights_diffInDays' => $nights,
            'nights_diff_method' => $nights_diff,
            'nights_after_max' => max(1, $nights),
            'room_id' => $room->id,
        ]);
        
        // Use the better calculation
        $nights = max(1, max($nights, $nights_diff));
        
        $pricePerNight = (int) ($room->type->price ?? 0);
        $breakfastFee = 80000;
        $includeBreakfast = $request->boolean('include_breakfast');
        $roomTotal = $pricePerNight * $nights;
        $breakfastAddon = $includeBreakfast ? ($breakfastFee * $nights) : 0;
        [$selectedRestaurantItems, $restaurantTotal] = $this->resolveRestaurantItems(
            $this->decodeRestaurantItems($request->query('restaurant_items', '[]'))
        );
        $totalPrice = $roomTotal + $breakfastAddon + $restaurantTotal;

        $room->load('type');

        // Load active bank accounts for payment
        $bankAccounts = BankAccount::where('is_active', true)->get();

        return view('fe.rooms.payment', compact(
            'room',
            'checkIn',
            'checkOut',
            'nights',
            'roomTotal',
            'breakfastFee',
            'breakfastAddon',
            'includeBreakfast',
            'selectedRestaurantItems',
            'restaurantTotal',
            'totalPrice'
        ));
    }

    /**
     * Store booking and payment
     */
    public function storePayment(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // Log incoming request
        Log::info('=== PAYMENT STORE REQUEST ===', [
            'method' => $request->method(),
            'payment_method' => $request->input('payment_method'),
            'has_file' => $request->hasFile('payment_proof'),
            'file_size' => $request->hasFile('payment_proof') ? $request->file('payment_proof')->getSize() : null,
        ]);

        // Validate input
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'total_price' => 'nullable|numeric',
            'nights' => 'nullable|integer|min:1',
            'include_breakfast' => 'nullable|boolean',
            'payment_method' => 'required|in:cash,midtrans',
            'restaurant_items' => 'nullable|string',
        ]);

        Log::info('Validation passed', $validated);

        // Ensure selected room is still available.
        // If not, try to switch to another available room with the same type.
        $room = Room::find($validated['room_id']);
        if ($room->status !== 'available') {
            $replacementRoom = Room::where('room_type_id', $room->room_type_id)
                ->where('status', 'available')
                ->where('id', '!=', $room->id)
                ->first();

            if (!$replacementRoom) {
                return back()->with('error', 'Kamar tidak tersedia untuk tanggal yang dipilih');
            }

            Log::info('Switching room to available room with same type', [
                'requested_room_id' => $room->id,
                'replacement_room_id' => $replacementRoom->id,
                'room_type_id' => $room->room_type_id,
            ]);

            $room = $replacementRoom;
            $validated['room_id'] = $replacementRoom->id;
        }

        $room->loadMissing('type');
        $checkInDate = \Carbon\Carbon::parse($validated['check_in'])->startOfDay();
        $checkOutDate = \Carbon\Carbon::parse($validated['check_out'])->startOfDay();
        $nights = max(1, $checkInDate->diffInDays($checkOutDate));
        $includeBreakfast = $request->boolean('include_breakfast');
        $breakfastFee = $includeBreakfast ? (80000 * $nights) : 0;
        $pricePerNight = (int) ($room->type->price ?? 0);
        $decodedRestaurantItems = $this->decodeRestaurantItems($request->input('restaurant_items', '[]'));
        [$selectedRestaurantItems, $restaurantTotal] = $this->resolveRestaurantItems($decodedRestaurantItems);
        $calculatedTotalPrice = ($pricePerNight * $nights) + $breakfastFee + $restaurantTotal;


        // Create booking
        Log::info('Creating booking with data:', $validated);
        
        $booking = Booking::create([
            'guest_id' => $user->id,
            'room_id' => $validated['room_id'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'nights' => $nights,
            'include_breakfast' => $includeBreakfast,
            'total_price' => $calculatedTotalPrice,
            'status' => 'pending', // Booking pending until payment confirmed
        ]);

        if ($restaurantTotal > 0) {
            $restaurantOrder = RestaurantOrder::create([
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'total_price' => $restaurantTotal,
                'status' => 'ordered',
            ]);

            foreach ($selectedRestaurantItems as $item) {
                RestaurantOrderDetail::create([
                    'restaurant_order_id' => $restaurantOrder->id,
                    'restaurant_menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }
        }
        
        Log::info('Booking created with ID', ['booking_id' => $booking->id]);
        
        Log::info('Booking created successfully:', ['booking_id' => $booking->id, 'nights' => $booking->nights]);

        // Handle payment
        $paymentData = [
            'booking_id' => $booking->id,
            'amount' => $calculatedTotalPrice,
            'payment_method' => $validated['payment_method'],
        ];

        // Handle Midtrans payment
        if ($validated['payment_method'] === 'midtrans') {
            try {
                $midtransService = new \App\Services\MidtransService();
                $midtransResponse = $midtransService->createPaymentToken($booking, $user);
                $snapToken = $midtransResponse['snapToken'];
                
                // Save payment record with Midtrans status
                $paymentData['payment_status'] = 'pending';
                $paymentData['verification_status'] = 'pending';
                $paymentData['midtrans_order_id'] = $midtransResponse['order_id'];
                $payment = Payment::create($paymentData);
                
                Log::info('Midtrans payment initiated', ['booking_id' => $booking->id, 'midtrans_order_id' => $paymentData['midtrans_order_id']]);
                
                // Return Midtrans payment view
                return view('fe.rooms.payment-midtrans', [
                    'snapToken' => $snapToken,
                    'booking' => $booking,
                    'clientKey' => config('services.midtrans.client_key'),
                ]);
            } catch (\Exception $e) {
                Log::error('Midtrans Error', ['error' => $e->getMessage()]);
                return back()->with('error', 'Gagal membuat transaksi Midtrans: ' . $e->getMessage());
            }
        }

        // Cash payment
        if ($validated['payment_method'] === 'cash') {
            $paymentData['payment_status'] = 'pending';
            $paymentData['verification_status'] = 'pending';
            $booking->update(['status' => 'pending']);
        }

        // Create payment record
        $payment = Payment::create($paymentData);

        // Return success response
        return redirect()->route('booking.confirmation', $booking->id)
            ->with('success', 'Pemesanan Anda berhasil! ' . 
                ($validated['payment_method'] === 'bank_transfer' ? 
                 'Tunggu verifikasi admin untuk pembayaran transfer Anda.' : 
                 'Pembayaran tunai dapat dilakukan saat check-in.'));
    }

    /**
     * Show booking confirmation
     */
    public function bookingConfirmation(Booking $booking)
    {
        // Redirect to login if not authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $booking->load('room', 'payment', 'guest');
        
        if ($booking->guest_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Unauthorized');
        }

        Log::info('Booking confirmation page accessed', [
            'booking_id' => $booking->id,
            'booking_status' => $booking->status,
            'has_payment' => $booking->payment !== null,
            'payment_method' => $booking->payment?->payment_method,
            'midtrans_order_id' => $booking->payment?->midtrans_order_id,
            'midtrans_status' => $booking->payment?->midtrans_status,
        ]);

        if ($booking->payment && $booking->payment->payment_method === 'midtrans' && $booking->payment->payment_status !== 'completed') {
            try {
                Log::info('Checking Midtrans status', [
                    'booking_id' => $booking->id,
                    'order_id' => $booking->payment->midtrans_order_id,
                ]);

                $status = $this->paymentSynchronizer->syncBookingPayment($booking->payment);

                Log::info('Midtrans status retrieved', [
                    'booking_id' => $booking->id,
                    'transaction_status' => $status->transaction_status ?? null,
                    'fraud_status' => $status->fraud_status ?? null,
                    'transaction_id' => $status->transaction_id ?? null,
                ]);

                $booking->refresh()->load('room', 'payment', 'guest');
            } catch (\Exception $e) {
                Log::warning('Failed to check Midtrans status for booking', ['booking_id' => $booking->id, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            }
        }

        return view('fe.booking-confirmation', compact('booking'));
    }

    private function decodeRestaurantItems(string $rawItems): array
    {
        $items = json_decode($rawItems, true);
        return is_array($items) ? $items : [];
    }

    private function resolveRestaurantItems(array $requestedItems): array
    {
        if (empty($requestedItems)) {
            return [[], 0];
        }

        $quantities = [];
        foreach ($requestedItems as $item) {
            $menuId = isset($item['menu_id']) ? (int) $item['menu_id'] : 0;
            $quantity = isset($item['quantity']) ? (int) $item['quantity'] : 0;

            if ($menuId > 0 && $quantity > 0) {
                $quantities[$menuId] = ($quantities[$menuId] ?? 0) + $quantity;
            }
        }

        if (empty($quantities)) {
            return [[], 0];
        }

        $menus = RestaurantMenu::whereIn('id', array_keys($quantities))
            ->where('status', 'available')
            ->get()
            ->keyBy('id');

        $selectedItems = [];
        $restaurantTotal = 0;

        foreach ($quantities as $menuId => $quantity) {
            $menu = $menus->get($menuId);
            if (!$menu) {
                continue;
            }

            $price = (int) $menu->price;
            $subtotal = $price * $quantity;
            $restaurantTotal += $subtotal;

            $selectedItems[] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $subtotal,
            ];
        }

        return [$selectedItems, $restaurantTotal];
    }
}
