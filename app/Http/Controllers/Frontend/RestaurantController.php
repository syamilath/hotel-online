<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\RestaurantMenu;
use App\Models\RestaurantOrder;
use App\Models\RestaurantOrderDetail;
use App\Models\RestaurantOrderPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\MidtransPaymentSynchronizer;

class RestaurantController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected MidtransPaymentSynchronizer $paymentSynchronizer
    ) {
    }
    /**
     * Display restaurant menu page
     */
    public function index()
    {
        $menus = RestaurantMenu::where('status', 'available')->get();
        return view('fe.restaurant.index', compact('menus'));
    }

    /**
     * Show menu details
     */
    public function show(RestaurantMenu $menu)
    {
        return view('fe.restaurant.show', compact('menu'));
    }

    /**
     * Create new order
     */
    public function createOrder(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:restaurant_menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $totalPrice = 0;
        $order = RestaurantOrder::create([
            'user_id' => $user->id,
            'total_price' => 0,
            'status' => 'pending'
        ]);

        foreach ($validated['items'] as $item) {
            $menu = RestaurantMenu::find($item['menu_id']);
            $itemPrice = $menu->price * $item['quantity'];
            $totalPrice += $itemPrice;

            RestaurantOrderDetail::create([
                'restaurant_order_id' => $order->id,
                'restaurant_menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'price' => $menu->price,
                'subtotal' => $itemPrice
            ]);
        }

        $order->update(['total_price' => $totalPrice]);

        return response()->json([
            'success' => true,
            'message' => 'Order created successfully',
            'order_id' => $order->id,
            'total_price' => $totalPrice
        ], 201);
    }

    /**
     * Get user orders
     */
    public function myOrders()
    {
        $orders = RestaurantOrder::where('user_id', Auth::id())
            ->with('details.menu')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('fe.restaurant.orders', compact('orders'));
    }

    /**
     * Get order detail
     */
    public function orderDetail(RestaurantOrder $order)
    {
        $this->authorize('view', $order);
        $order->load('details.menu');
        
        return view('fe.restaurant.order-detail', compact('order'));
    }

    /**
     * Cancel order
     */
    public function cancelOrder(RestaurantOrder $order)
    {
        $this->authorize('update', $order);
        
        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending orders can be cancelled'
            ], 400);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Order cancelled successfully'
        ]);
    }

    /**
     * Get order details as JSON
     */
    public function getOrder(RestaurantOrder $order)
    {
        $this->authorize('view', $order);
        
        return response()->json([
            'id' => $order->id,
            'user_id' => $order->user_id,
            'total_price' => $order->total_price,
            'status' => $order->status,
            'created_at' => $order->created_at,
            'details' => $order->details()->with('menu')->get()->map(function ($detail) {
                return [
                    'id' => $detail->id,
                    'menu_id' => $detail->restaurant_menu_id,
                    'quantity' => $detail->quantity,
                    'price' => $detail->price,
                    'subtotal' => $detail->subtotal,
                    'menu' => [
                        'id' => $detail->menu->id,
                        'name' => $detail->menu->name,
                        'price' => $detail->menu->price,
                        'photo_url' => $detail->menu->foto_url
                    ]
                ];
            })->toArray()
        ]);
    }

    /**
     * Show checkout page with payment methods
     */
    public function checkout(Request $request)
    {
        $orderId = $request->query('order_id');
        
        if (!$orderId) {
            return redirect()->route('restaurant.index')->with('error', 'Order tidak ditemukan');
        }

        $order = RestaurantOrder::with('details.menu')->findOrFail($orderId);
        $this->authorize('view', $order);
        
        return view('fe.restaurant.checkout', compact('order'));
    }

    /**
     * Process checkout and handle payment
     */
    public function checkoutProcess(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:restaurant_orders,id',
            'payment_method' => 'required|in:cash,midtrans',
        ]);

        $user = Auth::user();
        $order = RestaurantOrder::with('details.menu')->findOrFail($validated['order_id']);
        
        // Check authorization
        $this->authorize('view', $order);

        // Handle Midtrans payment
        if ($validated['payment_method'] === 'midtrans') {
            try {
                $midtransService = new \App\Services\MidtransService();

                $snapData = (object) [
                    'id' => $order->id,
                    'total_price' => $order->total_price,
                    'nights' => 1,
                ];

                $midtransResponse = $midtransService->createPaymentToken($snapData, $user, [
                    'order_prefix' => 'RESTAURANT',
                    'item_id' => 'RESTAURANT-' . $order->id,
                    'item_name' => 'Pesanan Restoran #' . $order->id,
                    'quantity' => 1,
                    'finish_url' => route('restaurant.order.confirmation', $order),
                    'pending_url' => route('restaurant.order.confirmation', $order),
                    'error_url' => route('restaurant.checkout', ['order_id' => $order->id]),
                ]);
                $snapToken = $midtransResponse['snapToken'];
                
                // Create payment record
                RestaurantOrderPayment::updateOrCreate(
                    ['restaurant_order_id' => $order->id],
                    [
                        'restaurant_order_id' => $order->id,
                        'amount' => $order->total_price,
                        'payment_method' => 'midtrans',
                        'payment_status' => 'pending',
                        'verification_status' => 'pending',
                        'midtrans_order_id' => $midtransResponse['order_id'],
                    ]
                );
                
                Log::info('Midtrans payment for restaurant order', ['order_id' => $order->id]);
                
                // Return Midtrans payment view
                return view('fe.restaurant.payment-midtrans', [
                    'snapToken' => $snapToken,
                    'order' => $order,
                    'clientKey' => config('services.midtrans.client_key'),
                ]);
            } catch (\Exception $e) {
                Log::error('Midtrans Error for Restaurant', ['error' => $e->getMessage()]);
                return back()->with('error', 'Gagal membuat transaksi Midtrans: ' . $e->getMessage());
            }
        }

        // Cash payment
        if ($validated['payment_method'] === 'cash') {
            RestaurantOrderPayment::updateOrCreate(
                ['restaurant_order_id' => $order->id],
                [
                    'restaurant_order_id' => $order->id,
                    'amount' => $order->total_price,
                    'payment_method' => 'cash',
                    'payment_status' => 'pending',
                    'verification_status' => 'pending',
                ]
            );

            $order->update(['status' => 'pending']);
        }

        // Redirect to confirmation
        return redirect()->route('restaurant.order.confirmation', $order)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Order confirmation page
     */
    public function orderConfirmation(RestaurantOrder $order)
    {
        $this->authorize('view', $order);
        $order->load('details.menu', 'payment');
        
        // Check Midtrans payment status if webhook or browser redirect hasn't updated it yet
        if ($order->payment && $order->payment->payment_method === 'midtrans' && $order->payment->payment_status !== 'completed') {
            try {
                $this->paymentSynchronizer->syncRestaurantPayment($order->payment);
                $order->refresh()->load('details.menu', 'payment');
            } catch (\Exception $e) {
                Log::warning('Failed to check Midtrans status', ['order_id' => $order->id, 'error' => $e->getMessage()]);
            }
        }
        
        return view('fe.restaurant.confirmation', compact('order'));
    }
}
