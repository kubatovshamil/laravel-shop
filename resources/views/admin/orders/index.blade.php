@extends('layouts.app')

@section('title', 'Заказы — админка Ларька')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Админка</span>
            <h1>Заказы</h1>
        </div>
    </div>

    @include('admin.partials.nav')

    <div class="panel">
        <form class="toolbar" method="get" action="{{ route('admin.orders.index') }}">
            <div class="field">
                <label for="q">Поиск</label>
                <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Номер, имя или email">
            </div>
            <div class="field">
                <label for="status">Статус</label>
                <select id="status" name="status">
                    <option value="">Все статусы</option>
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn--ghost btn--sm" type="submit">Фильтровать</button>
            <span class="spacer"></span>
            <span class="muted">Всего: {{ $orders->total() }}</span>
        </form>

        @if($orders->isEmpty())
            <p class="muted">Заказов не найдено.</p>
        @else
            <div class="table-wrap">
                <table class="data">
                    <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Покупатель</th>
                        <th>Товаров</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><strong>{{ $order->number }}</strong></td>
                            <td>
                                {{ $order->customer_name }}<br>
                                <span class="muted">{{ $order->customer_email }}</span>
                            </td>
                            <td>{{ $order->items_count }}</td>
                            <td>{{ $order->formattedTotal() }}</td>
                            <td><span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span></td>
                            <td>{{ $order->created_at?->format('d.m.Y H:i') }}</td>
                            <td><a class="text-link" href="{{ route('admin.orders.show', $order) }}">Открыть</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {{ $orders->links('partials.pagination') }}
        @endif
    </div>
@endsection
