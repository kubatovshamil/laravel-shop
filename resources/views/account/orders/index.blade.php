@extends('layouts.app')

@section('title', 'Мои заказы — Ларек')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Личный кабинет</span>
            <h1>Мои заказы</h1>
        </div>
        <a class="btn btn--ghost" href="{{ route('catalog.index') }}">В каталог</a>
    </div>

    @if($orders->isEmpty())
        <div class="empty-state">
            <h2>Заказов пока нет</h2>
            <p class="muted">Когда оформите первый заказ, он появится здесь.</p>
            <a class="btn" href="{{ route('catalog.index') }}">Выбрать товары</a>
        </div>
    @else
        <div class="panel">
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><strong>{{ $order->number }}</strong></td>
                            <td>{{ $order->created_at?->format('d.m.Y H:i') }}</td>
                            <td><span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span></td>
                            <td>{{ $order->formattedTotal() }}</td>
                            <td><a class="text-link" href="{{ route('account.orders.show', $order) }}">Подробнее</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{ $orders->links('partials.pagination') }}
        </div>
    @endif
@endsection
