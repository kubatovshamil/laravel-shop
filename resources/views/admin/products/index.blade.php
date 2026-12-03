@extends('layouts.app')

@section('title', 'Товары — админка Ларька')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Админка</span>
            <h1>Товары</h1>
        </div>
        <a class="btn" href="{{ route('admin.products.create') }}">+ Новый товар</a>
    </div>

    @include('admin.partials.nav')

    <div class="panel">
        <form class="toolbar" method="get" action="{{ route('admin.products.index') }}">
            <div class="field">
                <label for="q">Поиск</label>
                <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Название или описание">
            </div>
            <div class="field">
                <label for="status">Статус</label>
                <select id="status" name="status">
                    <option value="">Все</option>
                    <option value="inactive" @selected($filters['status'] === 'inactive')>Скрытые</option>
                </select>
            </div>
            <button class="btn btn--ghost btn--sm" type="submit">Фильтровать</button>
            <span class="spacer"></span>
            <span class="muted">Всего: {{ $products->total() }}</span>
        </form>

        @if($products->isEmpty())
            <p class="muted">Товаров не найдено.</p>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th></th>
                        <th>Товар</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>Остаток</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                @if($product->image_url)
                                    <img class="thumb" src="{{ $product->image_url }}" alt="">
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong><br>
                                <span class="muted">{{ $product->slug }}</span>
                            </td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td>{{ $product->formattedPrice() }}</td>
                            <td>{{ $product->stock }} шт.</td>
                            <td>
                                <span class="badge {{ $product->is_active ? 'badge--success' : 'badge--danger' }}">
                                    {{ $product->is_active ? 'Активен' : 'Скрыт' }}
                                </span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="text-link" href="{{ route('admin.products.edit', $product) }}">Изменить</a>
                                    <form method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Удалить товар «{{ $product->name }}»?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="link-danger" type="submit">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{ $products->links('partials.pagination') }}
        @endif
    </div>
@endsection
