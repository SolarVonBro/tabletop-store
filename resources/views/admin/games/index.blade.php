@extends('layouts.app')

@section('title', 'Управление играми')

@section('content')
    <h1 class="mb-4">Управление играми</h1>

    <a href="{{ route('admin.games.create') }}" class="btn btn-primary mb-3">Добавить новую игру</a>

    <div style="background-color: white; border-radius: 10px; padding: 20px;">
        @if($games->isEmpty())
            <p class="text-center">Игры не найдены</p>
        @else
            <table class="table table-hover">
                <thead>
                <tr>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Остаток</th>
                    <th>Активна</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($games as $game)
                    <tr>
                        <td>{{ $game->title }}</td>
                        <td>{{ $game->category->name }}</td>
                        <td>{{ number_format($game->price, 2, '.', ' ') }} ₽</td>
                        <td>{{ $game->stock }}</td>
                        <td>
                            @if($game->is_active)
                                <span class="badge bg-success">Да</span>
                            @else
                                <span class="badge bg-danger">Нет</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-sm btn-warning">Изменить</a>
                            <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Удалить?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            {{ $games->links('pagination::bootstrap-5') }}
        @endif
    </div>
@endsection
