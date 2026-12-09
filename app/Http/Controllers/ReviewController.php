<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ReviewController extends Controller
{
    /**
     * Save the buyer's review of the seller for a completed order.
     */
    public function store(StoreReviewRequest $request, Order $order): RedirectResponse
    {
        $order->review()->create([
            ...$request->validated(),
            'seller_id' => $order->listing->user_id,
            'buyer_id' => $request->user()->id,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Thanks for your review!']);

        return back();
    }
}
