<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Notifications\NewOrderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Runs on the queue, so the buyer does not wait for the email to send.
 */
class NotifySellerOfNewOrder implements ShouldQueue
{
    public function handle(OrderPlaced $event): void
    {
        $order = $event->order->load('listing.seller');

        $order->listing->seller->notify(new NewOrderNotification($order));
    }
}
