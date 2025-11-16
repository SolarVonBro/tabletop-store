<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'rating':
                    $query->orderBy('average_rating', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $games = $query->paginate(12);
        $categories = Category::all();

        return view('games.index', [
            'games' => $games,
            'categories' => $categories,
        ]);
    }

    public function show(Game $game)
    {
        if (!$game->is_active) {
            abort(404);
        }

        $reviews = $game->reviews()->latest()->paginate(5);
        $relatedGames = Game::where('category_id', $game->category_id)
            ->where('id', '!=', $game->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('games.show', [
            'game' => $game,
            'reviews' => $reviews,
            'relatedGames' => $relatedGames,
        ]);
    }
}
