@extends('layouts.app')

@section('title', 'Мои заказы')

@section('content')
    <h1 class="mb-4">Мои заказы</h1>

    <div style="background-color: white; border-radius: 10px; padding: 20px;">
        @if($orders->isEmpty())
            <p class="text-center text-muted">У вас еще нет заказов</p>
        @else
            <table class="table table-hover">
                <thead>
                <tr>
                    <th>Номер заказа</th>
                    <th>Дата</th>
                    <th>Статус</th>
                    <th>Сумма</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'shipped' ? 'info' : ($order->status === 'cancelled' ? 'danger' : 'warning')) }}">
                                @switch($order->status)
                                    @case('pending') В ожидании @break
                                    @case('processing') Обработка @break
                                    @case('shipped') Отправлено @break
                                    @case('delivered') Доставлено @break
                                    @case('cancelled') Отменено @break
                                @endswitch
                            </span>
                        </td>
                        <td>{{ number_format($order->total_amount + $order->shipping_cost, 2, '.', ' ') }} ₽</td>
                        <td>
                            <a href="{{ route('profile.show-order', $order->id) }}" class="btn btn-sm btn-info">Просмотр</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            {{ $orders->links('pagination::bootstrap-5') }}
        @endif
    </div>
@endsection
