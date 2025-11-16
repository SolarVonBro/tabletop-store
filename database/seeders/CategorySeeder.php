<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Стратегические игры', 'description' => 'Игры, требующие планирования и тактики'],
            ['name' => 'Семейные игры', 'description' => 'Игры для всей семьи'],
            ['name' => 'Парти-игры', 'description' => 'Веселые игры для компании'],
            ['name' => 'Квесты и кооперативные', 'description' => 'Игры, где нужно работать вместе'],
            ['name' => 'Абстрактные игры', 'description' => 'Классические и абстрактные игры'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'description' => $category['description'],
                'slug' => Str::slug($category['name']),
            ]);
        }
    }
}
