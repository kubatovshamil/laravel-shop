@extends('layouts.app')

@section('title', ($product->exists ? 'Редактирование товара' : 'Новый товар').' — админка')

@section('content')
    <nav class="breadcrumbs">
        <a href="{{ route('admin.products.index') }}">Товары</a>
        <span>/</span>
        <span>{{ $product->exists ? $product->name : 'Новый товар' }}</span>
    </nav>

    <div class="page-head">
        <div>
            <span class="eyebrow">Админка</span>
            <h1>{{ $product->exists ? 'Редактирование товара' : 'Новый товар' }}</h1>
        </div>
        <a class="btn btn--ghost" href="{{ route('admin.products.index') }}">К списку</a>
    </div>

    <div class="panel">
        <form method="post" action="{{ $action }}">
            @csrf
            @if($method !== 'POST')
                @method($method)
            @endif

            <div class="form-grid">
                <div class="field">
                    <label for="name">Название</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="slug">Slug (необязательно)</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $product->slug) }}" placeholder="Сгенерируется из названия">
                    @error('slug') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="category_id">Категория</label>
                    <select id="category_id" name="category_id">
                        <option value="">Без категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="image_url">Ссылка на изображение</label>
                    <input id="image_url" name="image_url" type="text" value="{{ old('image_url', $product->image_url) }}" placeholder="/images/covers/electronics.svg или https://...">
                    @error('image_url') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="price">Цена, ₽</label>
                    <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $product->exists ? number_format($product->price_cents / 100, 2, '.', '') : '') }}" required>
                    @error('price') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="stock">Остаток, шт.</label>
                    <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock ?? 0) }}" required>
                    @error('stock') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field field--full">
                    <label for="description">Описание</label>
                    <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
                    @error('description') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <label class="checkbox">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                Показывать товар в каталоге
            </label>

            <button class="btn" type="submit">{{ $product->exists ? 'Сохранить изменения' : 'Создать товар' }}</button>
            <a class="btn btn--ghost" href="{{ route('admin.products.index') }}" style="margin-left:8px">Отмена</a>
        </form>
    </div>
@endsection
