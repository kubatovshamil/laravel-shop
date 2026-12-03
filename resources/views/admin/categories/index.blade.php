@extends('layouts.app')

@section('title', 'Категории — админка Ларька')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Админка</span>
            <h1>Категории</h1>
        </div>
    </div>

    @include('admin.partials.nav')

    <div class="split">
        <div class="panel">
            <h2>Новая категория</h2>
            <form method="post" action="{{ route('admin.categories.store') }}">
                @csrf

                <div class="field">
                    <label for="name">Название</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required>
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="slug">Slug (необязательно)</label>
                    <input id="slug" name="slug" type="text" value="{{ old('slug') }}" placeholder="Сгенерируется из названия">
                    @error('slug') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="description">Описание</label>
                    <textarea id="description" name="description">{{ old('description') }}</textarea>
                    @error('description') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <button class="btn" type="submit">Создать</button>
            </form>
        </div>

        <div class="panel">
            <h2>Все категории</h2>

            @if($categories->isEmpty())
                <p class="muted">Категорий пока нет.</p>
            @else
                <div class="cart-list">
                    @foreach($categories as $category)
                        <div style="padding-bottom:16px;border-bottom:1px solid var(--line)">
                            <form method="post" action="{{ route('admin.categories.update', $category) }}">
                                @csrf
                                @method('PUT')
                                <div class="form-grid">
                                    <div class="field">
                                        <label>Название</label>
                                        <input name="name" type="text" value="{{ $category->name }}" required>
                                    </div>
                                    <div class="field">
                                        <label>Slug</label>
                                        <input name="slug" type="text" value="{{ $category->slug }}" required>
                                    </div>
                                </div>
                                <div class="row-actions">
                                    <button class="btn btn--sm" type="submit">Сохранить</button>
                                    <span class="muted">{{ $category->products_count }} товаров</span>
                                </div>
                            </form>

                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" style="margin-top:8px" onsubmit="return confirm('Удалить категорию «{{ $category->name }}»?')">
                                @csrf
                                @method('DELETE')
                                <button class="link-danger" type="submit">Удалить категорию</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                {{ $categories->links('partials.pagination') }}
            @endif
        </div>
    </div>
@endsection
