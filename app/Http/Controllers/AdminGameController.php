<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminGameController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $games = Game::with('category')->paginate(20);

        return view('admin.games.index', ['games' => $games]);
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.games.create', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rules' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_players' => 'required|integer|min:1',
            'max_players' => 'required|integer|min:1',
            'playing_time' => 'nullable|integer|min:0',
            'age_rating' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
//            $path = $request->file('image')->store('public/game_images');
//            $validated['image_path'] = str_replace('public/', 'storage/', $path);
            $path = $request->file('image')?->store('game_images', 'public');
            $validated['image_path'] = $path;
        }

        $validated['slug'] = Str::slug($validated['title'] . '-' . uniqid());

        Game::create($validated);

        return redirect()->route('admin.games.index')->with('success', 'Игра добавлена!');
    }


    public function edit(Game $game)
    {
        //dd($game);
        $categories = Category::all();

        return view('admin.games.edit', ['game' => $game, 'categories' => $categories]);
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'rules' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_players' => 'required|integer|min:1',
            'max_players' => 'required|integer|min:1',
            'playing_time' => 'nullable|integer|min:0',
            'age_rating' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            //$path = $request->file('image')->store('public/game_images');
            $path = $request->file('image')?->store('game_images', 'public');
            $validated['image_path'] = $path;
        }

        $game->update($validated);

        return redirect()->route('admin.games.index')->with('success', 'Игра обновлена!');
    }


    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Игра удалена!');
    }
}
