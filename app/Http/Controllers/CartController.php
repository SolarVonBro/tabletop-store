<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Game;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show()
    {
        $user = auth()->user();
        $cartItems = $user->cartItems()->with('game')->get();

        return view('cart.show', ['cartItems' => $cartItems]);
    }

    public function add(Request $request, Game $game)
    {
        if (!$game->is_active || !$game->isInStock()) {
            return back()->withErrors('Товар недоступен.');
        }

        $user = auth()->user();
        $quantity = $request->integer('quantity', 1);

        if ($quantity < 1 || $quantity > $game->stock) {
            return back()->withErrors('Неверное количество товара.');
        }

        $cartItem = $user->cartItems()->where('game_id', $game->id)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;

            if ($newQuantity > $game->stock) {
                return back()->withErrors('Недостаточно товара в наличии.');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'user_id' => $user->id,
                'game_id' => $game->id,
                'quantity' => $quantity,
                'price' => $game->price,
            ]);
        }

        return back()->with('success', 'Товар добавлен в корзину!');
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $cartItem = $user->cartItems()->findOrFail($request->cart_item_id);
        $quantity = $request->integer('quantity', 1);

        if ($quantity < 1 || $quantity > $cartItem->game->stock) {
            return back()->withErrors('Неверное количество товара.');
        }

        if ($quantity === 0) {
            $cartItem->delete();
        } else {
            $cartItem->update(['quantity' => $quantity]);
        }

        return back()->with('success', 'Корзина обновлена!');
    }

    public function remove($cartItemId)
    {
        $user = auth()->user();
        $cartItem = $user->cartItems()->findOrFail($cartItemId);
        $cartItem->delete();

        return back()->with('success', 'Товар удален из корзины!');
    }

    public function clear()
    {
        $user = auth()->user();
        $user->cartItems()->delete();

        return back()->with('success', 'Корзина очищена!');
    }
}
