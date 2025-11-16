<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Game $game)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review = Review::where('user_id', $user->id)
            ->where('game_id', $game->id)
            ->first();

        if ($review) {
            $review->update($validated);
        } else {
            $isVerifiedPurchase = $user->orders()
                ->whereHas('items', function ($q) use ($game) {
                    $q->where('game_id', $game->id);
                })
                ->exists();

            Review::create([
                'user_id' => $user->id,
                'game_id' => $game->id,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
                'is_verified_purchase' => $isVerifiedPurchase,
            ]);
        }

        return back()->with('success', 'Отзыв опубликован!');
    }

    public function delete($reviewId)
    {
        $review = auth()->user()->reviews()->findOrFail($reviewId);
        $game = $review->game;
        $review->delete();

        return back()->with('success', 'Отзыв удален!');
    }
}
