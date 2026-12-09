<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use App\Notifications\OrderStatusNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Runs on the queue, so the seller does not wait for the email to send.
 */
class NotifyBuyerOfStatusChange implements ShouldQueue
{
    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order->load(['buyer', 'listing']);

        $order->buyer->notify(new OrderStatusNotification($order));
    }
}
