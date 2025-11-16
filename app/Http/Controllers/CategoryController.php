<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $games = $category->games()
            ->where('is_active', true)
            ->paginate(12);

        return view('categories.show', [
            'category' => $category,
            'games' => $games,
        ]);
    }
}
