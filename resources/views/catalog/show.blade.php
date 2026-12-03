@extends('layouts.app')

@section('title', $product->name.' — Ларек')

@section('content')
    <nav class="breadcrumbs" aria-label="Хлебные крошки">
        <a href="{{ route('home') }}">Главная</a>
        <span>/</span>
        <a href="{{ route('catalog.index') }}">Каталог</a>
        @if($product->category)
            <span>/</span>
            <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
        @endif
        <span>/</span>
        <span>{{ $product->name }}</span>
    </nav>

    <section class="product-detail">
        <div class="product-detail-media">
            @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            @else
                <span class="cover-placeholder">{{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}</span>
            @endif
        </div>

        <div class="product-detail-info">
            <span class="eyebrow">{{ $product->category?->name ?? 'Без категории' }}</span>
            <h1>{{ $product->name }}</h1>
            <div class="product-meta" style="justify-content:flex-start; gap:16px;">
                <span class="price">{{ $product->formattedPrice() }}</span>
                <span class="stock {{ $product->isInStock() ? 'in' : 'out' }}">
                    {{ $product->isInStock() ? 'В наличии: '.$product->stock.' шт.' : 'Нет в наличии' }}
                </span>
            </div>

            <p>{{ $product->description ?: 'Описание скоро появится.' }}</p>

            @if($product->isInStock())
                <form method="post" action="{{ route('cart.store', $product) }}">
                    @csrf
                    <div class="buy-row">
                        <label class="muted" for="quantity">Количество</label>
                        <input class="qty-input" id="quantity" name="quantity" type="number" min="1" max="{{ $product->stock }}" value="1">
                        <button class="btn" type="submit">Добавить в корзину</button>
                    </div>
                </form>
            @else
                <button class="btn" type="button" disabled>Нет в наличии</button>
            @endif

            <div class="features" style="grid-template-columns:1fr 1fr; margin-top:28px;">
                <div class="feature">
                    <strong>Быстрая доставка</strong>
                    <span>Отправим в течение 1–2 дней.</span>
                </div>
                <div class="feature">
                    <strong>Лёгкий возврат</strong>
                    <span>14 дней на возврат без вопросов.</span>
                </div>
            </div>
        </div>
    </section>

    @if($related->isNotEmpty())
        <section style="margin-top:56px">
            <div class="section-head">
                <h2>Похожие товары</h2>
            </div>
            <div class="product-grid">
                @foreach($related as $relatedProduct)
                    @include('partials.product-card', ['product' => $relatedProduct])
                @endforeach
            </div>
        </section>
    @endif
@endsection
