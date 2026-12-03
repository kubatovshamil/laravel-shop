@extends('layouts.app')

@section('title', 'Админка — Ларек')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Управление магазином</span>
            <h1>Обзор</h1>
        </div>
        <a class="btn btn--ghost" href="{{ route('admin.products.create') }}">Добавить товар</a>
    </div>

    @include('admin.partials.nav')

    <div class="stat-grid">
        <div class="stat-box">
            <span>Товары</span>
            <strong>{{ $stats['products'] }}</strong>
        </div>
        <div class="stat-box">
            <span>Заказы</span>
            <strong>{{ $stats['orders'] }}</strong>
        </div>
        <div class="stat-box">
            <span>Выручка</span>
            <strong>{{ \App\Support\Money::format($stats['revenue']) }}</strong>
        </div>
        <div class="stat-box">
            <span>Ждут оплаты</span>
            <strong>{{ $stats['pending'] }}</strong>
        </div>
    </div>

    <div class="split">
        <div class="panel">
            <div class="section-head" style="margin-bottom:12px">
                <h2 style="font-size:22px;margin:0">Последние заказы</h2>
                <a class="text-link" href="{{ route('admin.orders.index') }}">Все →</a>
            </div>

            @if($recentOrders->isEmpty())
                <p class="muted">Заказов пока нет.</p>
            @else
                <div class="table-wrap">
                    <table class="data">
                        <thead>
                        <tr>
                            <th>Номер</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td><a class="text-link" href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a></td>
                                <td>{{ $order->formattedTotal() }}</td>
                                <td><span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="panel">
            <div class="section-head" style="margin-bottom:12px">
                <h2 style="font-size:22px;margin:0">Заканчиваются</h2>
                <a class="text-link" href="{{ route('admin.products.index') }}">Товары →</a>
            </div>

            @if($lowStock->isEmpty())
                <p class="muted">Все товары в достатке.</p>
            @else
                <div class="table-wrap">
                    <table class="data">
                        <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Остаток</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($lowStock as $product)
                            <tr>
                                <td><a class="text-link" href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a></td>
                                <td><span class="badge {{ $product->stock === 0 ? 'badge--danger' : 'badge--warning' }}">{{ $product->stock }} шт.</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
