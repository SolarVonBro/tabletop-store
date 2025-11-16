@extends('layouts.app')

@section('title', 'Заказ ' . $order->order_number)

@section('content')
    <h1 class="mb-4">Заказ {{ $order->order_number }}</h1>

    <div class="row">
        <div class="col-md-8">
            <div style="background-color: white; border-radius: 10px; padding: 20px; margin-bottom: 20px;">
                <h5>Информация о заказе</h5>
                <hr>

                <p><strong>Статус:</strong>
                    <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'shipped' ? 'info' : ($order->status === 'cancelled' ? 'danger' : 'warning')) }}">
                    @switch($order->status)
                            @case('pending') В ожидании @break
                            @case('processing') Обработка @break
                            @case('shipped') Отправлено @break
                            @case('delivered') Доставлено @break
                            @case('cancelled') Отменено @break
                        @endswitch
                </span>
                </p>
                <p><strong>Дата заказа:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>

                @if($order->shipped_at)
                    <p><strong>Дата отправки:</strong> {{ $order->shipped_at->format('d.m.Y H:i') }}</p>
                @endif

                @if($order->delivered_at)
                    <p><strong>Дата доставки:</strong> {{ $order->delivered_at->format('d.m.Y H:i') }}</p>
                @endif
            </div>

            <div style="background-color: white; border-radius: 10px; padding: 20px; margin-bottom: 20px;">
                <h5>Товары в заказе</h5>
                <hr>

                <table class="table">
                    <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Количество</th>
                        <th>Цена</th>
                        <th>Сумма</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <a href="{{ route('games.show', $item->game->slug) }}">
                                    {{ $item->game->title }}
                                </a>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price, 2, '.', ' ') }} ₽</td>
                            <td>{{ number_format($item->getSubtotal(), 2, '.', ' ') }} ₽</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div style="background-color: white; border-radius: 10px; padding: 20px;">
                <h5>Адрес доставки</h5>
                <hr>

                <p>{{ $order->shipping_address }}<br>
                    {{ $order->shipping_postal_code }}, {{ $order->shipping_city }}<br>
                    {{ $order->shipping_country }}</p>

                <p><strong>Номер телефона:</strong> {{ $order->phone_number }}</p>

                @if($order->notes)
                    <p><strong>Комментарий:</strong> {{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div style="background-color: white; border-radius: 10px; padding: 20px;">
                <h5>Итого</h5>
                <hr>

                <p>Товары: <strong>{{ number_format($order->total_amount, 2, '.', ' ') }} ₽</strong></p>
                <p>Доставка: <strong>{{ number_format($order->shipping_cost, 2, '.', ' ') }} ₽</strong></p>
                <hr>
                <h5>К оплате: <strong>{{ number_format($order->total_amount + $order->shipping_cost, 2, '.', ' ') }} ₽</strong></h5>

                @if($order->canBeCancelled())
                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Отменить заказ?')">
                            Отменить заказ
                        </button>
                    </form>
                @endif

                <a href="{{ route('profile.orders') }}" class="btn btn-secondary w-100 mt-2">Все заказы</a>
            </div>
        </div>
    </div>
@endsection
