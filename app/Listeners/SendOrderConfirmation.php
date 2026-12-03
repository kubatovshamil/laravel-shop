<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\OrderConfirmationMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmation implements ShouldQueue
{
    public int $tries = 3;

    public int $backoff = 30;

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->loadMissing('items');

        Mail::to($order->customer_email)->send(new OrderConfirmationMail($order));
    }
}
