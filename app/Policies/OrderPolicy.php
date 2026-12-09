<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Only the seller can move an order forward.
     */
    public function update(User $user, Order $order): bool
    {
        return $order->listing->user_id === $user->id;
    }

    /**
     * Only the buyer can review, once, after the order is completed.
     */
    public function review(User $user, Order $order): bool
    {
        return $order->buyer_id === $user->id
            && $order->status === Order::COMPLETED
            && ! $order->review()->exists();
    }
}
