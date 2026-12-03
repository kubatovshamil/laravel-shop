@extends('layouts.app')

@section('title', 'Вход — Ларек')

@section('content')
    <div class="panel auth-card">
        <h1>Вход в аккаунт</h1>
        <p class="muted">Войдите, чтобы видеть свои заказы и сохранять корзину.</p>

        <form method="post" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="password">Пароль</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1">
                Запомнить меня
            </label>

            <button class="btn btn--block" type="submit">Войти</button>
        </form>

        <p class="auth-alt">
            Нет аккаунта? <a class="text-link" href="{{ route('register') }}">Зарегистрироваться</a>
        </p>
        <p class="muted" style="font-size:13px">
            Демо-доступ: admin@shop.test / password
        </p>
    </div>
@endsection
