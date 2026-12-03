<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ларек — вещи с характером')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">Л</span>
            <span>Ларек</span>
        </a>

        <nav class="nav" aria-label="Основная навигация">
            <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'is-active' : '' }}">Каталог</a>
            @auth
                <a href="{{ route('account.orders.index') }}" class="{{ request()->routeIs('account.*') ? 'is-active' : '' }}">Мои заказы</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'is-active' : '' }}">Админка</a>
                @endif
            @endauth
        </nav>

        <div class="header-actions">
            @auth
                <span class="header-user" title="{{ auth()->user()->email }}">{{ auth()->user()->name }}</span>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn--ghost btn--sm" type="submit">Выйти</button>
                </form>
            @else
                <a class="text-link" href="{{ route('login') }}">Войти</a>
                <a class="btn btn--ghost btn--sm" href="{{ route('register') }}">Регистрация</a>
            @endauth

            <a class="cart-link" href="{{ route('cart.index') }}">
                Корзина
                <span class="cart-count">{{ $cartItemsCount ?? 0 }}</span>
            </a>
        </div>
    </div>
</header>

<main class="container">
    @if(session('status'))
        <div class="flash" role="status">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert" role="alert">
            <strong>Проверьте форму:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <span>© {{ date('Y') }} Ларек. Учебный проект на Laravel {{ app()->version() }}.</span>
        <span>Blade · SQLite · Очереди · PHPUnit</span>
    </div>
</footer>
</body>
</html>
