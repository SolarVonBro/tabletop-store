@extends('layouts.app')

@section('title', 'Добавить игру')

@section('content')
    <h1 class="mb-4">Добавить новую игру</h1>

    <div class="row">
        <div class="col-md-8">
            <div style="background-color: white; border-radius: 10px; padding: 20px;">
                <form action="{{ route('admin.games.store') }}" enctype="multipart/form-data" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Категория</label>
                        <select class="form-select @error('category_id') is-invalid @enderror"
                                id="category_id" name="category_id" required>
                            <option value="">Выберите категорию</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') === (string)$category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Название</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Изображение игры</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if(isset($game) && $game->image_path)
                            <div class="mt-2">
                                <img src="{{ asset($game->image_path) }}" alt="Изображение игры" style="max-height: 150px;">
                            </div>
                        @endif
                    </div>


                    <div class="mb-3">
                        <label for="rules" class="form-label">Правила игры</label>
                        <textarea class="form-control @error('rules') is-invalid @enderror"
                                  id="rules" name="rules" rows="4">{{ old('rules') }}</textarea>
                        @error('rules')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Цена</label>
                        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror"
                               id="price" name="price" value="{{ old('price') }}" required>
                        @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">Количество на складе</label>
                        <input type="number" class="form-control @error('stock') is-invalid @enderror"
                               id="stock" name="stock" value="{{ old('stock', 0) }}" required>
                        @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="min_players" class="form-label">Минимум игроков</label>
                        <input type="number" class="form-control @error('min_players') is-invalid @enderror"
                               id="min_players" name="min_players" value="{{ old('min_players', 2) }}" required>
                        @error('min_players')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="max_players" class="form-label">Максимум игроков</label>
                        <input type="number" class="form-control @error('max_players') is-invalid @enderror"
                               id="max_players" name="max_players" value="{{ old('max_players', 6) }}" required>
                        @error('max_players')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="playing_time" class="form-label">Время игры (в минутах)</label>
                        <input type="number" class="form-control @error('playing_time') is-invalid @enderror"
                               id="playing_time" name="playing_time" value="{{ old('playing_time') }}">
                        @error('playing_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="age_rating" class="form-label">Возрастное ограничение</label>
                        <input type="number" class="form-control @error('age_rating') is-invalid @enderror"
                               id="age_rating" name="age_rating" value="{{ old('age_rating') }}">
                        @error('age_rating')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Добавить игру</button>
                    <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">Отмена</a>
                </form>
            </div>
        </div>
    </div>
@endsection
