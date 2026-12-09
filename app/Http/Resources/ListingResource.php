<?php

namespace App\Http\Resources;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Listing
 */
class ListingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'price' => (float) $this->price,
            'currency' => 'EUR',
            'status' => $this->status,
            'game' => [
                'name' => $this->game->name,
                'slug' => $this->game->slug,
            ],
            'seller' => $this->seller->name,
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
