@extends('layouts.app')

@section('title', 'Корзина — Ларек')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Ваш заказ</span>
            <h1>Корзина</h1>
        </div>
    </div>

    @if($cart->isEmpty())
        <div class="empty-state">
            <h2>Пока пусто</h2>
            <p class="muted">Добавьте что-нибудь из каталога — и здесь появится ваш заказ.</p>
            <a class="btn" href="{{ route('catalog.index') }}">Перейти в каталог</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="panel">
                <div class="cart-list">
                    @foreach($cart->items as $item)
                        <div class="cart-row">
                            <a class="cart-thumb" href="{{ route('catalog.show', $item->product) }}">
                                @if($item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" loading="lazy">
                                @else
                                    <span class="cover-placeholder">{{ mb_strtoupper(mb_substr($item->product->name, 0, 1)) }}</span>
                                @endif
                            </a>

                            <div>
                                <h3><a href="{{ route('catalog.show', $item->product) }}">{{ $item->product->name }}</a></h3>
                                <span class="muted">
                                    {{ $item->product->category?->name ?? 'Без категории' }} ·
                                    {{ $item->product->formattedPrice() }} за шт.
                                </span>
                            </div>

                            <div class="cart-controls">
                                <form class="qty-form" method="post" action="{{ route('cart.update', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input class="qty-input" name="quantity" type="number" min="1" max="{{ $item->product->stock }}" value="{{ $item->quantity }}" aria-label="Количество">
                                    <button class="btn btn--ghost btn--sm" type="submit">OK</button>
                                </form>

                                <strong>{{ \App\Support\Money::format($item->subtotalCents()) }}</strong>

                                <form method="post" action="{{ route('cart.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="link-danger" type="submit">Удалить</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <aside class="panel summary">
                <h2>Итого</h2>
                <div class="summary-row">
                    <span>Товаров</span>
                    <span>{{ $cart->itemsCount() }} шт.</span>
                </div>
                <div class="summary-row">
                    <span>Доставка</span>
                    <span>Бесплатно</span>
                </div>
                <div class="summary-row total">
                    <span>Сумма</span>
                    <span>{{ \App\Support\Money::format($cart->totalCents()) }}</span>
                </div>

                <a class="btn btn--block" href="{{ route('checkout.index') }}">Оформить заказ</a>
                <a class="btn btn--ghost btn--block" style="margin-top:10px" href="{{ route('catalog.index') }}">Продолжить покупки</a>

                <p class="muted" style="font-size:13px;margin:16px 0 0">
                    Оформить заказ можно без регистрации. Гостевая корзина перенесётся в аккаунт, если вы войдёте.
                </p>
            </aside>
        </div>
    @endif
@endsection
