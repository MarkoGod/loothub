<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ListingResource;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ListingController extends Controller
{
    /**
     * List active listings, optionally filtered by game and type.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'game' => ['nullable', 'string', 'exists:games,slug'],
            'type' => ['nullable', 'string', 'in:'.implode(',', Listing::TYPES)],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $listings = Listing::query()
            ->with(['game', 'seller'])
            ->where('status', 'active')
            ->when($filters['game'] ?? null, fn (Builder $query, string $slug) => $query->whereRelation('game', 'slug', $slug))
            ->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('type', $type))
            ->latest()
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();

        return ListingResource::collection($listings);
    }

    /**
     * Show a single listing.
     */
    public function show(Listing $listing): ListingResource
    {
        return new ListingResource($listing->load(['game', 'seller']));
    }
}
