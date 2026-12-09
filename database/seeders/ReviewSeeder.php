<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Gives the demo sellers some completed sales with reviews,
 * so ratings show up on the marketplace right away.
 */
class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $comments = [
            'Fast delivery, everything as described.',
            'Great seller, would buy again!',
            'Took a bit longer than expected, but all good.',
            'Super friendly and quick. 10/10.',
            null,
        ];

        Listing::query()
            ->where('status', 'active')
            ->inRandomOrder()
            ->take(12)
            ->get()
            ->each(function (Listing $listing) use ($comments) {
                $buyer = User::query()->whereKeyNot($listing->user_id)->inRandomOrder()->first();

                $listing->update(['status' => 'sold']);

                $order = Order::create([
                    'listing_id' => $listing->id,
                    'buyer_id' => $buyer->id,
                    'price' => $listing->price,
                    'status' => Order::COMPLETED,
                ]);

                $order->review()->create([
                    'seller_id' => $listing->user_id,
                    'buyer_id' => $buyer->id,
                    'rating' => fake()->numberBetween(3, 5),
                    'comment' => fake()->randomElement($comments),
                ]);
            });
    }
}
