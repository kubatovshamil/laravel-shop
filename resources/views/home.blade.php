@extends('layouts.app')

@section('title', 'Ларек — вещи с характером')

@section('content')
    <section class="hero">
        <div class="hero-card">
            <span class="eyebrow" style="color:rgba(255,255,255,.65)">Новая коллекция</span>
            <h1>Вещи с характером для дома и работы</h1>
            <p>
                Небольшой магазин с продуманным каталогом, живой корзиной и понятным оформлением.
                Учебный проект на Laravel: от запросов и очередей до тестов.
            </p>
            <div class="hero-actions">
                <a class="btn" href="{{ route('catalog.index') }}">Перейти в каталог</a>
                <a class="btn btn--ghost" href="{{ route('catalog.index', ['sort' => 'price_asc']) }}">Сначала недорогие</a>
            </div>
        </div>

        <div class="hero-side">
            <div class="stat-card">
                <span class="eyebrow">В наличии</span>
                <strong>{{ $products->count() }}</strong>
                <span class="muted">новинок в подборке</span>
            </div>
            <div class="stat-card">
                <span class="eyebrow">Категории</span>
                <strong>{{ $categories->count() }}</strong>
                <span class="muted">на любой вкус</span>
            </div>
        </div>
    </section>

    <section>
        <div class="section-head">
            <h2>Категории</h2>
            <a class="text-link" href="{{ route('catalog.index') }}">Весь каталог →</a>
        </div>
        <div class="category-grid">
            @foreach($categories as $category)
                <a class="category-card" href="{{ route('catalog.index', ['category' => $category->slug]) }}">
                    <strong>{{ $category->name }}</strong>
                    <span>{{ $category->products_count }} {{ $category->products_count === 1 ? 'товар' : 'товаров' }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section>
        <div class="section-head">
            <div>
                <span class="eyebrow">Только что приехало</span>
                <h2>Новинки</h2>
            </div>
            <a class="text-link" href="{{ route('catalog.index') }}">Смотреть все →</a>
        </div>

        <div class="product-grid">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>

    <section class="features">
        <div class="feature">
            <strong>Бесплатная доставка</strong>
            <span>По городу при заказе от 3 000 ₽.</span>
        </div>
        <div class="feature">
            <strong>Честные остатки</strong>
            <span>Количество товара проверяется при оформлении.</span>
        </div>
        <div class="feature">
            <strong>Живая поддержка</strong>
            <span>Ответим на почту в течение рабочего дня.</span>
        </div>
    </section>
@endsection
