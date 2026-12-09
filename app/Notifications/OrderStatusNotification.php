<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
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
        $status = str_replace('_', ' ', $this->order->status);

        return (new MailMessage)
            ->subject('Order update: '.$this->order->listing->title)
            ->line('Your order "'.$this->order->listing->title.'" is now '.$status.'.')
            ->action('View your orders', route('orders.index'));
    }
}
