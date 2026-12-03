@extends('layouts.app')

@section('title', 'Каталог — Ларек')

@section('content')
    <div class="catalog-layout">
        <aside class="filters">
            <h2>Фильтры</h2>
            <form method="get" action="{{ route('catalog.index') }}">
                <div class="field">
                    <label for="q">Поиск</label>
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Например, наушники">
                </div>

                <div class="field">
                    <label for="category">Категория</label>
                    <select id="category" name="category">
                        <option value="">Все категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="sort">Сортировка</label>
                    <select id="sort" name="sort">
                        <option value="newest" @selected($filters['sort'] === 'newest')>Сначала новые</option>
                        <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Сначала дешёвые</option>
                        <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Сначала дорогие</option>
                        <option value="name" @selected($filters['sort'] === 'name')>По названию</option>
                    </select>
                </div>

                <button class="btn btn--block" type="submit">Показать</button>

                @if($filters['q'] !== '' || $filters['category'] !== '')
                    <p style="margin:12px 0 0">
                        <a class="text-link" href="{{ route('catalog.index') }}">Сбросить фильтры</a>
                    </p>
                @endif
            </form>
        </aside>

        <section>
            <div class="catalog-main-head">
                <div>
                    <span class="eyebrow">Каталог</span>
                    <h1>Все товары</h1>
                    <span class="muted">Найдено: {{ $products->total() }}</span>
                </div>
            </div>

            @if($products->isEmpty())
                <div class="empty-state">
                    <h2>Ничего не нашлось</h2>
                    <p class="muted">Попробуйте изменить запрос или выбрать другую категорию.</p>
                    <a class="btn" href="{{ route('catalog.index') }}">Сбросить фильтры</a>
                </div>
            @else
                <div class="product-grid">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                {{ $products->links('partials.pagination') }}
            @endif
        </section>
    </div>
@endsection
