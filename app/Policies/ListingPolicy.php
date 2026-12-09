<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    /**
     * Sellers can edit their own listings while they are still for sale.
     */
    public function update(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id && $listing->status === 'active';
    }

    /**
     * Sellers can remove their own listings while they are still for sale.
     * Sold listings stay, because orders and reviews point to them.
     */
    public function delete(User $user, Listing $listing): bool
    {
        return $this->update($user, $listing);
    }
}
