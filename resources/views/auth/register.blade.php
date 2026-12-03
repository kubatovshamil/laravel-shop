@extends('layouts.app')

@section('title', 'Регистрация — Ларек')

@section('content')
    <div class="panel auth-card">
        <h1>Регистрация</h1>
        <p class="muted">Создайте аккаунт — гостевая корзина перенесётся автоматически.</p>

        <form method="post" action="{{ route('register.store') }}">
            @csrf

            <div class="field">
                <label for="name">Имя</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name">
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="password">Пароль</label>
                <input id="password" name="password" type="password" required autocomplete="new-password">
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Пароль ещё раз</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
            </div>

            <button class="btn btn--block" type="submit">Создать аккаунт</button>
        </form>

        <p class="auth-alt">
            Уже есть аккаунт? <a class="text-link" href="{{ route('login') }}">Войти</a>
        </p>
    </div>
@endsection
