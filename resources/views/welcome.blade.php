@extends('layouts.app')

@section('title', 'Кубик и Карты - Главная')

@section('content')
    <div class="row mb-5">
        <div class="col-12">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 20px; border-radius: 10px; text-align: center;">
                <h1 style="font-size: 48px; margin-bottom: 20px;">Добро пожаловать в Кубик и Карты!</h1>
                <p style="font-size: 20px; margin-bottom: 30px;">Выбирайте лучшие настольные игры для вашей компании</p>
                <a href="{{ route('games.index') }}" class="btn btn-light btn-lg">Перейти в каталог</a>
            </div>
        </div>
    </div>

    <h2 class="mb-4">Популярные игры</h2>

    <div class="row">
        @forelse($games as $game)
            <div class="col-md-3 mb-4">
                <div class="game-card">
                    <img class="game-image" src="{{ Str::of($game->image_path)->when($game->image_path, fn($x) => Storage::url($x), fn()=> URL::to('img/DefaultImage.jpg')) }}" alt="">
                    <div class="game-info">
                        <div class="game-title">{{ $game->title }}</div>
                        <div class="game-price">{{ number_format($game->price, 2, '.', ' ') }} ₽</div>
                        @if($game->average_rating > 0)
                            <div class="game-rating">
                                ⭐ {{ number_format($game->average_rating, 1) }}
                                ({{ $game->review_count }} отзывов)
                            </div>
                        @else
                            <div class="game-rating">Нет отзывов</div>
                        @endif
                        <p class="small text-muted flex-grow-1">
                            {{ Str::limit($game->description, 80) }}
                        </p>
                        <a href="{{ route('games.show', $game->slug) }}" class="btn btn-primary btn-sm">
                            Подробнее
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Товары не найдены</p>
            </div>
        @endforelse
    </div>
@endsection
