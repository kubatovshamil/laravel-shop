<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Заказ оформлен</title>
</head>
<body style="margin:0;padding:0;background:#f4f1ea;font-family:Arial,Helvetica,sans-serif;color:#1f2933;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f1ea;padding:32px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;">
                <tr>
                    <td style="background:#14532d;padding:28px 32px;color:#ffffff;">
                        <div style="font-size:13px;letter-spacing:1.5px;text-transform:uppercase;opacity:.75;">Ларек</div>
                        <h1 style="margin:8px 0 0;font-size:24px;">Спасибо за заказ!</h1>
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px;">
                        <p style="margin:0 0 16px;">Здравствуйте, {{ $order->customer_name }}!</p>
                        <p style="margin:0 0 24px;line-height:1.6;">
                            Заказ <strong>{{ $order->number }}</strong> принят. Мы свяжемся с вами
                            для подтверждения доставки по адресу: {{ $order->shipping_address }}.
                        </p>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:24px;">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td style="padding:10px 0;border-bottom:1px solid #e5e7eb;">
                                        {{ $item->product_name }} × {{ $item->quantity }}
                                    </td>
                                    <td align="right" style="padding:10px 0;border-bottom:1px solid #e5e7eb;white-space:nowrap;">
                                        {{ number_format($item->subtotal_cents / 100, 0, ',', ' ') }} ₽
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td style="padding:16px 0 0;font-weight:bold;">Итого</td>
                                <td align="right" style="padding:16px 0 0;font-weight:bold;">{{ $order->formattedTotal() }}</td>
                            </tr>
                        </table>

                        <p style="margin:0;color:#6b7280;font-size:14px;">
                            Это письмо сформировано автоматически, отвечать на него не нужно.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
