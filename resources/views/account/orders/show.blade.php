@extends('layouts.app')

@section('title', 'Заказ '.$order->number.' — Ларек')

@section('content')
    <nav class="breadcrumbs">
        <a href="{{ route('account.orders.index') }}">Мои заказы</a>
        <span>/</span>
        <span>{{ $order->number }}</span>
    </nav>

    <div class="page-head">
        <div>
            <span class="eyebrow">Заказ от {{ $order->created_at?->format('d.m.Y H:i') }}</span>
            <h1>{{ $order->number }}</h1>
        </div>
        <span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
    </div>

    <div class="split">
        <div class="panel">
            <h2>Товары</h2>
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Кол-во</th>
                        <th>Сумма</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}<br><span class="muted">{{ \App\Support\Money::format($item->unit_price_cents) }}</span></td>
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
        </div>

        <aside class="panel">
            <h2>Доставка</h2>
            <div class="detail-list">
                <div><span class="muted">Получатель</span><span>{{ $order->customer_name }}</span></div>
                <div><span class="muted">Email</span><span>{{ $order->customer_email }}</span></div>
                <div><span class="muted">Адрес</span><span>{{ $order->shipping_address }}</span></div>
            </div>
            <a class="btn btn--ghost btn--block" href="{{ route('account.orders.index') }}">Назад к заказам</a>
        </aside>
    </div>
@endsection
