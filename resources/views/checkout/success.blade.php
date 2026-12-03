@extends('layouts.app')

@section('title', 'Заказ оформлен — Ларек')

@section('content')
    <div class="order-success">
        <div class="success-icon">✓</div>
        <span class="eyebrow">Заказ {{ $order->number }}</span>
        <h1>Спасибо, {{ $order->customer_name }}!</h1>
        <p class="muted">
            Заказ принят и находится в статусе
            <span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>.
            Подтверждение отправлено на {{ $order->customer_email }}.
        </p>
    </div>

    <div class="panel" style="max-width:760px;margin:30px auto 0">
        <h2>Состав заказа</h2>
        <div class="table-wrap">
            <table class="data">
                <thead>
                <tr>
                    <th>Товар</th>
                    <th>Цена</th>
                    <th>Кол-во</th>
                    <th>Сумма</th>
                </tr>
                </thead>
                <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ \App\Support\Money::format($item->unit_price_cents) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ \App\Support\Money::format($item->subtotal_cents) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary-row total">
            <span>Итого</span>
            <span>{{ $order->formattedTotal() }}</span>
        </div>

        <div class="detail-list">
            <div><span class="muted">Адрес доставки</span><span>{{ $order->shipping_address }}</span></div>
            <div><span class="muted">Email</span><span>{{ $order->customer_email }}</span></div>
        </div>

        <a class="btn" href="{{ route('catalog.index') }}">Вернуться в каталог</a>
        @auth
            <a class="btn btn--ghost" href="{{ route('account.orders.index') }}" style="margin-left:8px">Мои заказы</a>
        @endauth
    </div>
@endsection
