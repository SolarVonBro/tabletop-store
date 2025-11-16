<header>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3">
                <a href="{{ route('home') }}" class="logo">🎲 Кубик и Карты</a>
            </div>
            <div class="col-md-6">
                <nav>
                    <ul>
                        <li><a href="{{ route('games.index') }}">Каталог</a></li>
                        @auth
                            <li><a href="{{ route('profile.show') }}">Профиль</a></li>
                            <li><a href="{{ route('cart.show') }}">Корзина</a></li>
                            @if(auth()->user()->email === 'admin@example.com')
                                <li><a href="{{ route('admin.games.index') }}">Админ-панель</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('login') }}">Вход</a></li>
                            <li><a href="{{ route('register.form') }}">Регистрация</a></li>
                        @endauth
                    </ul>
                </nav>
            </div>
            <div class="col-md-3 text-end">
                @auth
                    <span>{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Выход</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</header>
