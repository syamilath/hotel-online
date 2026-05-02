<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RestaurantOrder;
use App\Models\RestaurantOrderDetail;
use App\Models\RestaurantMenu;
use App\Models\User;

class RestaurantOrderController extends Controller
{
    public function index()
    {
        $orders = RestaurantOrder::with(['user', 'details.menu'])->latest()->get();
        return view('be.restaurant-orders.index', compact('orders'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        $menus = RestaurantMenu::orderBy('name')->get();

        return view('be.restaurant-orders.create', compact('users', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'menu_id' => 'required|exists:restaurant_menus,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $menu = RestaurantMenu::findOrFail($request->menu_id);
        $totalPrice = $menu->price * $request->quantity;

        $order = RestaurantOrder::create([
            'user_id' => $request->user_id,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        RestaurantOrderDetail::create([
            'restaurant_order_id' => $order->id,
            'restaurant_menu_id' => $menu->id,
            'quantity' => $request->quantity,
            'price' => $menu->price,
        ]);

        return redirect()->route('restaurant-orders.index')->with('success', 'Pesanan restoran berhasil dibuat.');
    }

    public function show(RestaurantOrder $restaurantOrder)
    {
        $restaurantOrder->load(['user', 'details.menu']);
        return view('be.restaurant-orders.show', compact('restaurantOrder'));
    }

    public function edit(RestaurantOrder $restaurantOrder)
    {
        return view('be.restaurant-orders.edit', compact('restaurantOrder'));
    }

    public function update(Request $request, RestaurantOrder $restaurantOrder)
    {
        $request->validate([
            'status' => 'required|in:pending,ordered,confirmed',
        ]);

        $restaurantOrder->update(['status' => $request->status]);

        // Update payment status when order is confirmed
        if ($request->status === 'confirmed' && $restaurantOrder->payment) {
            $restaurantOrder->payment->update([
                'payment_status' => 'completed',
                'verification_status' => 'verified'
            ]);
        }

        return redirect()->route('restaurant-orders.index')->with('success', 'Status pesanan restoran berhasil diupdate.');
    }

    public function destroy(RestaurantOrder $restaurantOrder)
    {
        $restaurantOrder->delete();
        return redirect()->route('restaurant-orders.index')->with('success', 'Pesanan restoran berhasil dihapus.');
    }
}
