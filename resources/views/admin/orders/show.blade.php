@extends('layouts.app')

@section('title', 'Заказ '.$order->number.' — админка')

@section('content')
    <nav class="breadcrumbs">
        <a href="{{ route('admin.orders.index') }}">Заказы</a>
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

    @include('admin.partials.nav')

    <div class="split">
        <div class="panel">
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
        </div>

        <div>
            <div class="panel" style="margin-bottom:22px">
                <h2>Покупатель</h2>
                <div class="detail-list">
                    <div><span class="muted">Имя</span><span>{{ $order->customer_name }}</span></div>
                    <div><span class="muted">Email</span><span>{{ $order->customer_email }}</span></div>
                    <div><span class="muted">Адрес</span><span>{{ $order->shipping_address }}</span></div>
                    <div><span class="muted">Аккаунт</span><span>{{ $order->user_id ? '#'.$order->user_id : 'Гостевой' }}</span></div>
                </div>
            </div>

            <div class="panel">
                <h2>Статус</h2>
                @error('status') <div class="alert">{{ $message }}</div> @enderror
                <form method="post" action="{{ route('admin.orders.status', $order) }}">
                    @csrf
                    @method('PATCH')

                    <div class="field">
                        <label for="status">Новый статус</label>
                        <select id="status" name="status">
                            @foreach($statuses as $value => $label)
                                <option value="{{ $value }}" @selected($order->status->value === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button class="btn" type="submit">Обновить статус</button>
                </form>

                <p class="muted" style="font-size:13px;margin:14px 0 0">
                    Допустимые переходы: ожидает оплаты → оплачен / отменён; оплачен → отправлен / отменён;
                    отправлен → выполнен. Это защищает историю заказа от случайных изменений.
                </p>
            </div>
        </div>
    </div>
@endsection
