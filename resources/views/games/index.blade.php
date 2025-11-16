@extends('layouts.app')

@section('title', 'Каталог игр')

@section('content')
    <h1 class="mb-4">Каталог настольных игр</h1>

    <div class="row mb-4">
        <div class="col-md-3">
            <form action="{{ route('games.index') }}" method="GET">
                <div class="mb-3">
                    <label class="form-label">Поиск</label>
                    <input type="text" class="form-control" name="search"
                           value="{{ request('search') }}" placeholder="Название игры...">
                </div>

                <div class="mb-3">
                    <label class="form-label">Категория</label>
                    <select class="form-select" name="category">
                        <option value="">Все категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}"
                                @selected(request('category') === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Сортировка</label>
                    <select class="form-select" name="sort">
                        <option value="">По умолчанию</option>
                        <option value="price_low" @selected(request('sort') === 'price_low')>
                            Цена: от низкой к высокой
                        </option>
                        <option value="price_high" @selected(request('sort') === 'price_high')>
                            Цена: от высокой к низкой
                        </option>
                        <option value="rating" @selected(request('sort') === 'rating')>
                            По рейтингу
                        </option>
                        <option value="newest" @selected(request('sort') === 'newest')>
                            Новые
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">Применить фильтры</button>
                <a href="{{ route('games.index') }}" class="btn btn-secondary w-100 mt-2">Сбросить</a>
            </form>
        </div>

        <div class="col-md-9">
            <div class="row">
                @forelse($games as $game)
                    <div class="col-md-4 mb-4">
                        <div class="game-card">
                            <img class="game-image" src="{{ Str::of($game->image_path)->when($game->image_path, fn($x) => Storage::url($x), fn()=> URL::to('img/DefaultImage.jpg')) }}" alt="">
                            <div class="game-info">
                                <div class="game-title">{{ $game->title }}</div>
                                <div class="game-price">{{ number_format($game->price, 2, '.', ' ') }} ₽</div>
                                @if($game->average_rating > 0)
                                    <div class="game-rating">
                                        ⭐ {{ number_format($game->average_rating, 1) }}
                                    </div>
                                @else
                                    <div class="game-rating">Нет отзывов</div>
                                @endif
                                <p class="small text-muted">
                                    👥 {{ $game->min_players }}-{{ $game->max_players }} игроков
                                </p>
                                @if($game->playing_time)
                                    <p class="small text-muted">
                                        ⏱ {{ $game->playing_time }} мин
                                    </p>
                                @endif
                                @if($game->isInStock())
                                    <span class="badge bg-success">В наличии</span>
                                @else
                                    <span class="badge bg-danger">Нет в наличии</span>
                                @endif
                                <a href="{{ route('games.show', $game->id) }}" class="btn btn-primary btn-sm mt-2 w-100">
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

            {{ $games->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
