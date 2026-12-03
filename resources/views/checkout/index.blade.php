@extends('layouts.app')

@section('title', 'Оформление заказа — Ларек')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Последний шаг</span>
            <h1>Оформление заказа</h1>
        </div>
    </div>

    <div class="checkout-layout">
        <div class="panel">
            <h2>Контактные данные</h2>
            <p class="muted" style="margin-top:-8px">Мы отправим подтверждение заказа на указанную почту.</p>

            <form method="post" action="{{ route('checkout.store') }}">
                @csrf

                <div class="field">
                    <label for="customer_name">Имя и фамилия</label>
                    <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', $user?->name) }}" required autocomplete="name">
                    @error('customer_name') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="customer_email">Email</label>
                    <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $user?->email) }}" required autocomplete="email">
                    @error('customer_email') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="shipping_address">Адрес доставки</label>
                    <textarea id="shipping_address" name="shipping_address" required placeholder="Город, улица, дом, квартира">{{ old('shipping_address') }}</textarea>
                    @error('shipping_address') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <button class="btn" type="submit">Подтвердить заказ</button>
                <a class="btn btn--ghost" href="{{ route('cart.index') }}" style="margin-left:8px">Вернуться в корзину</a>
            </form>
        </div>

        <aside class="panel summary">
            <h2>Ваш заказ</h2>
            @foreach($cart->items as $item)
                <div class="summary-row">
                    <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                    <span>{{ \App\Support\Money::format($item->subtotalCents()) }}</span>
                </div>
            @endforeach
            <div class="summary-row total">
                <span>Итого</span>
                <span>{{ \App\Support\Money::format($cart->totalCents()) }}</span>
            </div>
            <p class="muted" style="font-size:13px;margin:14px 0 0">
                Доставка бесплатная. Оплата при получении — это демонстрационный проект.
            </p>
        </aside>
    </div>
@endsection
