<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'description',
        'rules',
        'price',
        'stock',
        'min_players',
        'max_players',
        'playing_time',
        'age_rating',
        'image_path',
        'average_rating',
        'review_count',
        'is_active',
        'slug',
    ];

    protected $casts = [
        'price' => 'float',
        'average_rating' => 'float',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function updateAverageRating()
    {
        $avgRating = $this->reviews()->avg('rating');
        $reviewCount = $this->reviews()->count();

        $this->update([
            'average_rating' => $avgRating ?? 0,
            'review_count' => $reviewCount,
        ]);
    }

    public function isInStock()
    {
        return $this->stock > 0;
    }
}
