<?php

namespace App\Http\Controllers;

use App\Events\OrderPlaced;
use App\Events\OrderStatusUpdated;
use App\Models\Listing;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    /**
     * Show what the user has bought and what they have sold.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $format = fn (Order $order) => [
            'id' => $order->id,
            'title' => $order->listing->title,
            'game' => $order->listing->game->name,
            'price' => $order->price,
            'status' => $order->status,
            'next_status' => $order->nextStatus(),
            'buyer' => $order->buyer->name,
            'seller' => $order->listing->seller->name,
            'created_at' => $order->created_at->diffForHumans(),
            'review' => $order->review?->only(['rating', 'comment']),
            'can_review' => $user->can('review', $order),
        ];

        $relations = ['listing.game', 'listing.seller', 'buyer', 'review'];

        return Inertia::render('orders/Index', [
            'purchases' => Order::query()
                ->with($relations)
                ->whereBelongsTo($user, 'buyer')
                ->latest()
                ->get()
                ->map($format),
            'sales' => Order::query()
                ->with($relations)
                ->whereRelation('listing', 'user_id', $user->id)
                ->latest()
                ->get()
                ->map($format),
        ]);
    }

    /**
     * Buy a listing.
     */
    public function store(Request $request, Listing $listing): RedirectResponse
    {
        abort_if($listing->user_id === $request->user()->id, 403, 'You cannot buy your own listing.');

        $order = DB::transaction(function () use ($request, $listing) {
            // Lock the row so two buyers can't purchase the same listing at once.
            $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);

            abort_if($listing->status !== 'active', 409, 'This listing has already been sold.');

            $listing->update(['status' => 'sold']);

            return Order::create([
                'listing_id' => $listing->id,
                'buyer_id' => $request->user()->id,
                'price' => $listing->price,
                'status' => Order::PENDING,
            ]);
        });

        OrderPlaced::dispatch($order);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Order placed! The seller has been notified.']);

        return to_route('orders.index');
    }

    /**
     * Move an order to its next status (pending → in progress → completed).
     */
    public function update(Order $order): RedirectResponse
    {
        Gate::authorize('update', $order);

        $next = $order->nextStatus();

        abort_if($next === null, 409, 'This order is already completed.');

        $order->update(['status' => $next]);

        OrderStatusUpdated::dispatch($order);

        return back();
    }
}
