<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        $games = [
            ['title' => 'Catan', 'description' => 'Классическая игра о торговле и развитии поселений', 'category' => 0, 'price' => 2500, 'stock' => 15, 'min_players' => 2, 'max_players' => 4, 'playing_time' => 90, 'age_rating' => 10],
            ['title' => 'Ticket to Ride', 'description' => 'Постройте сеть железных дорог', 'category' => 0, 'price' => 2800, 'stock' => 12, 'min_players' => 2, 'max_players' => 5, 'playing_time' => 45, 'age_rating' => 8],
            ['title' => 'Каркассон', 'description' => 'Постройте средневековый ландшафт', 'category' => 0, 'price' => 1500, 'stock' => 20, 'min_players' => 2, 'max_players' => 5, 'playing_time' => 45, 'age_rating' => 7],
            ['title' => 'Монополия', 'description' => 'Классическая игра о покупке и продаже', 'category' => 1, 'price' => 1200, 'stock' => 25, 'min_players' => 2, 'max_players' => 8, 'playing_time' => 120, 'age_rating' => 8],
            ['title' => 'Имаджинариум', 'description' => 'Угадывайте ассоциации друзей', 'category' => 2, 'price' => 1800, 'stock' => 30, 'min_players' => 3, 'max_players' => 6, 'playing_time' => 45, 'age_rating' => 10],
            ['title' => '活着 (Alive)', 'description' => 'Кооперативная игра о выживании', 'category' => 3, 'price' => 2200, 'stock' => 10, 'min_players' => 1, 'max_players' => 4, 'playing_time' => 60, 'age_rating' => 12],
        ];

        foreach ($games as $game) {
            Game::create([
                'category_id' => $categories[$game['category']]->id,
                'title' => $game['title'],
                'description' => $game['description'],
                'price' => $game['price'],
                'stock' => $game['stock'],
                'min_players' => $game['min_players'],
                'max_players' => $game['max_players'],
                'playing_time' => $game['playing_time'],
                'age_rating' => $game['age_rating'],
                'is_active' => true,
                'slug' => Str::slug($game['title'] . '-' . uniqid()),
            ]);
        }
    }
}
