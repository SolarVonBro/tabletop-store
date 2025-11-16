<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_id',
        'rating',
        'comment',
        'is_verified_purchase',
    ];

    protected $casts = [
        'is_verified_purchase' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    protected static function booted()
    {
        static::created(function ($review) {
            $review->game->updateAverageRating();
        });

        static::updated(function ($review) {
            $review->game->updateAverageRating();
        });

        static::deleted(function ($review) {
            $review->game->updateAverageRating();
        });
    }
}
