@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
    <h1 class="mb-4">Оформление заказа</h1>

    <div class="row">
        <div class="col-md-8">
            <div style="background-color: white; border-radius: 10px; padding: 20px;">
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf

                    <h5 class="mb-3">Адрес доставки</h5>

                    <div class="mb-3">
                        <label for="shipping_address" class="form-label">Адрес</label>
                        <input type="text" class="form-control @error('shipping_address') is-invalid @enderror"
                               id="shipping_address" name="shipping_address"
                               value="{{ old('shipping_address', $user->address) }}" required>
                        @error('shipping_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="shipping_city" class="form-label">Город</label>
                        <input type="text" class="form-control @error('shipping_city') is-invalid @enderror"
                               id="shipping_city" name="shipping_city"
                               value="{{ old('shipping_city', $user->city) }}" required>
                        @error('shipping_city')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="shipping_postal_code" class="form-label">Почтовый индекс</label>
                        <input type="text" class="form-control @error('shipping_postal_code') is-invalid @enderror"
                               id="shipping_postal_code" name="shipping_postal_code"
                               value="{{ old('shipping_postal_code', $user->postal_code) }}" required>
                        @error('shipping_postal_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="shipping_country" class="form-label">Страна</label>
                        <input type="text" class="form-control @error('shipping_country') is-invalid @enderror"
                               id="shipping_country" name="shipping_country"
                               value="{{ old('shipping_country', $user->country) }}" required>
                        @error('shipping_country')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone_number" class="form-label">Номер телефона</label>
                        <input type="text" class="form-control @error('phone_number') is-invalid @enderror"
                               id="phone_number" name="phone_number"
                               value="{{ old('phone_number', $user->phone_number) }}" required>
                        @error('phone_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Комментарий к заказу</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror"
                                  id="notes" name="notes" rows="3" placeholder="Укажите дополнительные пожелания...">{{ old('notes') }}</textarea>
                        @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Подтвердить заказ</button>
                </form>
            </div>
        </div>

        <div class="col-md-4">
            <div style="background-color: white; border-radius: 10px; padding: 20px;">
                <h5>Товары в заказе</h5>
                <hr>

                @foreach($cartItems as $item)
                    <div class="mb-3 pb-3" style="border-bottom: 1px solid #eee;">
                        <p class="mb-1">{{ $item->game->title }}</p>
                        <small class="text-muted">
                            {{ $item->quantity }} x {{ number_format($item->price, 2, '.', ' ') }} ₽ =
                            <strong>{{ number_format($item->getSubtotal(), 2, '.', ' ') }} ₽</strong>
                        </small>
                    </div>
                @endforeach

                <hr>
                <p>Товары: <strong>{{ number_format(auth()->user()->getCartTotal(), 2, '.', ' ') }} ₽</strong></p>
                <p>Доставка: <strong>500 ₽</strong></p>
                <h5 class="mt-3">К оплате: <strong>{{ number_format(auth()->user()->getCartTotal() + 500, 2, '.', ' ') }} ₽</strong></h5>
            </div>
        </div>
    </div>
@endsection
