@extends('layouts.app')

@section('title', 'Мои отзывы')

@section('content')
    <h1 class="mb-4">Мои отзывы</h1>

    <div style="background-color: white; border-radius: 10px; padding: 20px;">
        @if($reviews->isEmpty())
            <p class="text-center text-muted">Вы еще не оставили отзывов</p>
        @else
            @foreach($reviews as $review)
                <div class="mb-3 pb-3" style="border-bottom: 1px solid #eee;">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <strong>{{ $review->game->title }}</strong>
                            <div class="game-rating">⭐ {{ $review->rating }}/5</div>
                        </div>
                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                    </div>
                    <p>{{ $review->comment }}</p>
                    <form action="{{ route('reviews.delete', $review->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Удалить отзыв?')">Удалить</button>
                    </form>
                </div>
            @endforeach

            {{ $reviews->links('pagination::bootstrap-5') }}
        @endif
    </div>
@endsection
