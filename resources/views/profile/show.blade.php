@extends('layouts.app')

@section('title', 'Мой профиль')

@section('content')
    <h1 class="mb-4">Мой профиль</h1>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div style="background-color: white; border-radius: 10px; padding: 20px;">
                <h5>Меню профиля</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('profile.show') }}" class="text-decoration-none">Основная информация</a></li>
                    <li class="mb-2"><a href="{{ route('profile.edit') }}" class="text-decoration-none">Редактировать профиль</a></li>
                    <li class="mb-2"><a href="{{ route('profile.orders') }}" class="text-decoration-none">Мои заказы</a></li>
                    <li class="mb-2"><a href="{{ route('profile.reviews') }}" class="text-decoration-none">Мои отзывы</a></li>
                </ul>
            </div>
        </div>

        <div class="col-md-9">
            <div style="background-color: white; border-radius: 10px; padding: 20px;">
                <h2>Основная информация</h2>
                <hr>

                <div class="mb-3">
                    <strong>Имя:</strong> {{ $user->name }}
                </div>

                <div class="mb-3">
                    <strong>Email:</strong> {{ $user->email }}
                </div>

                @if($user->phone_number)
                    <div class="mb-3">
                        <strong>Номер телефона:</strong> {{ $user->phone_number }}
                    </div>
                @endif

                @if($user->address)
                    <div class="mb-3">
                        <strong>Адрес:</strong> {{ $user->address }}
                    </div>
                @endif

                @if($user->city)
                    <div class="mb-3">
                        <strong>Город:</strong> {{ $user->city }}
                    </div>
                @endif

                @if($user->postal_code)
                    <div class="mb-3">
                        <strong>Почтовый индекс:</strong> {{ $user->postal_code }}
                    </div>
                @endif

                @if($user->country)
                    <div class="mb-3">
                        <strong>Страна:</strong> {{ $user->country }}
                    </div>
                @endif

                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Редактировать профиль</a>
            </div>
        </div>
    </div>
@endsection
