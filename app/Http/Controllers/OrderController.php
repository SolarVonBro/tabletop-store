<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        $user = auth()->user();
        $cartItems = $user->cartItems()->with('game')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.show')->withErrors('Корзина пуста.');
        }

        return view('orders.create', ['cartItems' => $cartItems, 'user' => $user]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $cartItems = $user->cartItems()->with('game')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.show')->withErrors('Корзина пуста.');
        }

        $validated = $request->validate([
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:100',
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:100',
            'phone_number' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500',
        ]);

        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += $item->getSubtotal();
        }

        $shippingCost = 500;

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-' . uniqid(),
            'status' => 'pending',
            'total_amount' => $totalAmount,
            'shipping_cost' => $shippingCost,
            'shipping_address' => $validated['shipping_address'],
            'shipping_city' => $validated['shipping_city'],
            'shipping_postal_code' => $validated['shipping_postal_code'],
            'shipping_country' => $validated['shipping_country'],
            'phone_number' => $validated['phone_number'],
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'game_id' => $item->game_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ]);

            $item->game->decrement('stock', $item->quantity);
        }

        $user->cartItems()->delete();

        return redirect()->route('profile.show-order', $order->id)
            ->with('success', 'Заказ успешно создан!');
    }

    public function cancel($orderId)
    {
        $order = auth()->user()->orders()->findOrFail($orderId);

        if (!$order->canBeCancelled()) {
            return back()->withErrors('Этот заказ невозможно отменить.');
        }

        $order->update(['status' => 'cancelled']);

        foreach ($order->items as $item) {
            $item->game->increment('stock', $item->quantity);
        }

        return back()->with('success', 'Заказ отменен!');
    }
}
