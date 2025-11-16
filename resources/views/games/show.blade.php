@extends('layouts.app')

@section('title', $game->title)

@section('content')
    <div class="row mb-4">
        <div class="col-md-4">
            <img class="game-image" src="{{ Str::of($game->image_path)->when($game->image_path, fn($x) => Storage::url($x), fn()=> URL::to('img/DefaultImage.jpg')) }}" alt="" style="height: 400px">
        </div>

        <div class="col-md-8">
            <h1>{{ $game->title }}</h1>

            <div class="mb-3">
                <a href="{{ route('categories.show', $game->category->slug) }}" class="badge bg-secondary">
                    {{ $game->category->name }}
                </a>
            </div>

            <div class="mb-3">
                @if($game->average_rating > 0)
                    <div class="game-rating" style="font-size: 18px;">
                        ⭐ {{ number_format($game->average_rating, 1) }}
                        ({{ $game->review_count }} отзывов)
                    </div>
                @else
                    <div class="game-rating">Нет отзывов</div>
                @endif
            </div>

            <h2 class="text-danger mb-3">{{ number_format($game->price, 2, '.', ' ') }} ₽</h2>

            <p><strong>Количество игроков:</strong> {{ $game->min_players }}-{{ $game->max_players }}</p>
            @if($game->playing_time)
                <p><strong>Время игры:</strong> {{ $game->playing_time }} минут</p>
            @endif
            @if($game->age_rating)
                <p><strong>Возрастное ограничение:</strong> {{ $game->age_rating }}+</p>
            @endif
            <p><strong>В наличии:</strong> <span class="badge bg-{{ $game->isInStock() ? 'success' : 'danger' }}">
            {{ $game->stock }} шт.
        </span></p>

            <div class="mb-3">
                <p>{{ $game->description }}</p>
            </div>

            @if($game->rules)
                <div class="mb-3">
                    <details>
                        <summary style="cursor: pointer; font-weight: bold;">Правила игры</summary>
                        <div class="mt-2">{{ $game->rules }}</div>
                    </details>
                </div>
            @endif

            @auth
                @if($game->isInStock())
                    <form action="{{ route('cart.add', $game->slug) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="number" class="form-control" name="quantity" value="1"
                                   min="1" max="{{ $game->stock }}" required>
                            <button class="btn btn-primary" type="submit">Добавить в корзину</button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning">Товар временно недоступен</div>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg mb-3">Войти для покупки</a>
            @endauth
        </div>
    </div>

    <hr>

    <h3 class="mb-4">Отзывы ({{ $game->review_count }})</h3>

    @auth
        <div class="mb-4" style="background-color: white; padding: 20px; border-radius: 10px;">
            <h5>Оставить отзыв</h5>
            <form action="{{ route('reviews.store', $game->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="rating" class="form-label">Оценка</label>
                    <select class="form-select" id="rating" name="rating" required>
                        <option value="">Выберите оценку</option>
                        <option value="5">⭐⭐⭐⭐⭐ Отлично</option>
                        <option value="4">⭐⭐⭐⭐ Хорошо</option>
                        <option value="3">⭐⭐⭐ Среднее</option>
                        <option value="2">⭐⭐ Плохо</option>
                        <option value="1">⭐ Очень плохо</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="comment" class="form-label">Комментарий</label>
                    <textarea class="form-control" id="comment" name="comment" rows="3"
                              placeholder="Поделитесь своим мнением об этой игре..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Опубликовать отзыв</button>
            </form>
        </div>
    @else
        <div class="alert alert-info">
            <a href="{{ route('login') }}">Войдите</a>, чтобы оставить отзыв
        </div>
    @endauth

    <div class="row">
        @forelse($reviews as $review)
            <div class="col-12 mb-3">
                <div style="background-color: white; padding: 15px; border-radius: 10px; border-left: 4px solid var(--secondary-color);">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <strong>{{ $review->user->name }}</strong>
                            <div class="game-rating">⭐ {{ $review->rating }}/5</div>
                        </div>
                        @if($review->is_verified_purchase)
                            <span class="badge bg-success">Проверенная покупка</span>
                        @endif
                    </div>
                    <p>{{ $review->comment }}</p>
                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                    @auth
                        @if(auth()->user()->id === $review->user_id)
                            <form action="{{ route('reviews.delete', $review->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Удалить отзыв?')">Удалить</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">Пока нет отзывов</p>
            </div>
        @endforelse
    </div>

    {{ $reviews->links('pagination::bootstrap-5') }}

    <hr>

    <h3 class="mb-4">Похожие игры</h3>

    <div class="row">
        @forelse($relatedGames as $relatedGame)
            <div class="col-md-3 mb-4">
                <div class="game-card">
                    <img class="game-image" src="{{ Str::of($relatedGame->image_path)->when($relatedGame->image_path, fn($x) => Storage::url($x), fn()=> URL::to('img/DefaultImage.jpg')) }}" alt="">
                    <div class="game-info">
                        <div class="game-title">{{ $relatedGame->title }}</div>
                        <div class="game-price">{{ number_format($relatedGame->price, 2, '.', ' ') }} ₽</div>
                        <a href="{{ route('games.show', $relatedGame->slug) }}" class="btn btn-primary btn-sm mt-2 w-100">
                            Подробнее
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center">Похожие игры не найдены</p>
            </div>
        @endforelse
    </div>
@endsection
