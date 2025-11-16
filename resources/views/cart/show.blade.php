@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
    <h1 class="mb-4">Ваша корзина</h1>

    @if($cartItems->isEmpty())
        <div class="alert alert-info" role="alert">
            Корзина пуста. <a href="{{ route('games.index') }}">Перейти в каталог</a>
        </div>
    @else
        <div class="row">
            <div class="col-md-8">
                <div style="background-color: white; border-radius: 10px; padding: 20px;">
                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th>Игра</th>
                            <th>Цена</th>
                            <th>Количество</th>
                            <th>Сумма</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($cartItems as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('games.show', $item->game->slug) }}">
                                        {{ $item->game->title }}
                                    </a>
                                </td>
                                <td>{{ number_format($item->price, 2, '.', ' ') }} ₽</td>
                                <td>
                                    <form action="{{ route('cart.update') }}" method="POST" style="display: inline;">
                                        @csrf
                                        <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                        <input type="number" name="quantity" value="{{ $item->quantity }}"
                                               min="1" max="{{ $item->game->stock }}" class="form-control"
                                               style="width: 80px; display: inline;">
                                        <button type="submit" class="btn btn-sm btn-secondary">Обновить</button>
                                    </form>
                                </td>
                                <td><strong>{{ number_format($item->getSubtotal(), 2, '.', ' ') }} ₽</strong></td>
                                <td>
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST"
                                          style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="text-end mb-3">
                        <form action="{{ route('cart.clear') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary"
                                    onclick="return confirm('Очистить корзину?')">Очистить корзину</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div style="background-color: white; border-radius: 10px; padding: 20px;">
                    <h5>Итоговая сумма</h5>
                    <hr>
                    <p>Сумма товаров: <strong>{{ number_format(auth()->user()->getCartTotal(), 2, '.', ' ') }} ₽</strong></p>
                    <p>Доставка: <strong>500 ₽</strong></p>
                    <hr>
                    <h5>Всего: <strong>{{ number_format(auth()->user()->getCartTotal() + 500, 2, '.', ' ') }} ₽</strong></h5>
                    <a href="{{ route('orders.create') }}" class="btn btn-primary w-100 mt-3">Перейти к оформлению</a>
                    <a href="{{ route('games.index') }}" class="btn btn-secondary w-100 mt-2">Продолжить покупки</a>
                </div>
            </div>
        </div>
    @endif
@endsection
