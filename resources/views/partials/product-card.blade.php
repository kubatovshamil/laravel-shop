<article class="product-card">
    <a class="product-cover" href="{{ route('catalog.show', $product) }}" aria-label="{{ $product->name }}">
        @if($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <span class="cover-placeholder">{{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}</span>
        @endif
    </a>
    <div class="product-body">
        <span class="eyebrow">{{ $product->category?->name ?? 'Без категории' }}</span>
        <h3><a href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a></h3>
        <div class="product-meta">
            <span class="price">{{ $product->formattedPrice() }}</span>
            <span class="stock {{ $product->isInStock() ? 'in' : 'out' }}">
                {{ $product->isInStock() ? $product->stock.' шт.' : 'Нет' }}
            </span>
        </div>
        @if($product->isInStock())
            <form method="post" action="{{ route('cart.store', $product) }}">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button class="btn btn--sm btn--block" type="submit">В корзину</button>
            </form>
        @else
            <button class="btn btn--sm btn--block" type="button" disabled>Нет в наличии</button>
        @endif
    </div>
</article>
