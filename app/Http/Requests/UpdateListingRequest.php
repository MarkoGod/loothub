<?php

namespace App\Http\Requests;

class UpdateListingRequest extends StoreListingRequest
{
    /**
     * Only the seller can edit, and only while the listing is for sale.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('listing'));
    }
}
