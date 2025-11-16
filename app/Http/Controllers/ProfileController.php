<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show()
    {
        return view('profile.show', ['user' => auth()->user()]);
    }

    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
        ]);

        $user->update($validated);

        return redirect()->route('profile.show')->with('success', 'Профиль обновлен!');
    }

    public function orders()
    {
        $user = auth()->user();
        $orders = $user->orders()->latest()->paginate(10);

        return view('profile.orders', ['orders' => $orders]);
    }

    public function showOrder($id)
    {
        $order = auth()->user()->orders()->findOrFail($id);

        return view('profile.order-detail', ['order' => $order]);
    }

    public function reviews()
    {
        $user = auth()->user();
        $reviews = $user->reviews()->with('game')->latest()->paginate(10);

        return view('profile.reviews', ['reviews' => $reviews]);
    }
}
