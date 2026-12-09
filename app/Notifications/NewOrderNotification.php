<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    public function __construct(public Order $order) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New order: '.$this->order->listing->title)
            ->greeting('You made a sale!')
            ->line('Someone just bought "'.$this->order->listing->title.'" for €'.$this->order->price.'.')
            ->action('View your orders', route('orders.index'))
            ->line('Start working on it and mark it as in progress.');
    }
}
