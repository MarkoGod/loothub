<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreListingRequest;
use App\Models\Game;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ListingController extends Controller
{
    /**
     * Show all active listings, with optional filters.
     */
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'game' => ['nullable', 'string', 'exists:games,slug'],
            'type' => ['nullable', 'string', 'in:'.implode(',', Listing::TYPES)],
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'string', 'in:newest,price_asc,price_desc'],
        ]);

        $listings = Listing::query()
            ->with([
                'game:id,name,slug',
                'seller' => fn ($query) => $query->select('id', 'name')
                    ->withAvg('reviewsReceived', 'rating')
                    ->withCount('reviewsReceived'),
            ])
            ->where('status', 'active')
            ->when($filters['game'] ?? null, fn (Builder $query, string $slug) => $query->whereRelation('game', 'slug', $slug))
            ->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('type', $type))
            ->when($filters['search'] ?? null, fn (Builder $query, string $search) => $query->where('title', 'like', "%{$search}%"))
            ->when(
                $filters['sort'] ?? 'newest',
                fn (Builder $query, string $sort) => match ($sort) {
                    'price_asc' => $query->orderBy('price'),
                    'price_desc' => $query->orderByDesc('price'),
                    default => $query->latest(),
                },
            )
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Listing $listing) => [
                'id' => $listing->id,
                'is_own' => $listing->user_id === $request->user()->id,
                'title' => $listing->title,
                'type' => $listing->type,
                'price' => $listing->price,
                'game' => $listing->game->name,
                'seller' => $listing->seller->name,
                'seller_rating' => $listing->seller->reviews_received_avg_rating
                    ? round((float) $listing->seller->reviews_received_avg_rating, 1)
                    : null,
                'seller_reviews' => $listing->seller->reviews_received_count,
                'created_at' => $listing->created_at->diffForHumans(),
            ]);

        return Inertia::render('listings/Index', [
            'listings' => $listings,
            'games' => Game::query()->orderBy('name')->get(['name', 'slug']),
            'types' => Listing::TYPES,
            'filters' => [
                'game' => $filters['game'] ?? '',
                'type' => $filters['type'] ?? '',
                'search' => $filters['search'] ?? '',
                'sort' => $filters['sort'] ?? 'newest',
            ],
        ]);
    }

    /**
     * Show the form for creating a new listing.
     */
    public function create(): Response
    {
        return Inertia::render('listings/Create', [
            'games' => Game::query()->orderBy('name')->get(['id', 'name']),
            'types' => Listing::TYPES,
        ]);
    }

    /**
     * Store a new listing for the logged-in user.
     */
    public function store(StoreListingRequest $request): RedirectResponse
    {
        $request->user()->listings()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Your listing is live!']);

        return to_route('listings.index');
    }
}
