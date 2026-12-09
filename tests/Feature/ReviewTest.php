<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private function order(string $status = Order::COMPLETED): Order
    {
        $listing = Listing::factory()->create(['status' => 'sold']);

        return Order::create([
            'listing_id' => $listing->id,
            'buyer_id' => User::factory()->create()->id,
            'price' => $listing->price,
            'status' => $status,
        ]);
    }

    public function test_the_buyer_can_review_a_completed_order(): void
    {
        $order = $this->order();

        $this->actingAs($order->buyer)
            ->post(route('reviews.store', $order), ['rating' => 5, 'comment' => 'Great seller!'])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'order_id' => $order->id,
            'seller_id' => $order->listing->user_id,
            'buyer_id' => $order->buyer_id,
            'rating' => 5,
        ]);
    }

    public function test_an_order_can_only_be_reviewed_once(): void
    {
        $order = $this->order();

        $this->actingAs($order->buyer)->post(route('reviews.store', $order), ['rating' => 4]);
        $this->actingAs($order->buyer)
            ->post(route('reviews.store', $order), ['rating' => 1])
            ->assertForbidden();

        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_unfinished_orders_cannot_be_reviewed(): void
    {
        $order = $this->order(Order::IN_PROGRESS);

        $this->actingAs($order->buyer)
            ->post(route('reviews.store', $order), ['rating' => 5])
            ->assertForbidden();
    }

    public function test_only_the_buyer_can_review(): void
    {
        $order = $this->order();

        $this->actingAs(User::factory()->create())
            ->post(route('reviews.store', $order), ['rating' => 5])
            ->assertForbidden();
    }

    public function test_the_rating_must_be_between_one_and_five(): void
    {
        $order = $this->order();

        $this->actingAs($order->buyer)
            ->post(route('reviews.store', $order), ['rating' => 6])
            ->assertSessionHasErrors('rating');
    }

    public function test_the_marketplace_shows_the_sellers_average_rating(): void
    {
        $seller = User::factory()->create();

        foreach ([5, 4] as $rating) {
            $sold = Listing::factory()->for($seller, 'seller')->create(['status' => 'sold']);
            $order = Order::create([
                'listing_id' => $sold->id,
                'buyer_id' => User::factory()->create()->id,
                'price' => $sold->price,
                'status' => Order::COMPLETED,
            ]);
            $order->review()->create(['seller_id' => $seller->id, 'buyer_id' => $order->buyer_id, 'rating' => $rating]);
        }

        Listing::factory()->for($seller, 'seller')->create();

        $this->actingAs(User::factory()->create())
            ->get(route('listings.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('listings.data.0.seller_rating', 4.5)
                ->where('listings.data.0.seller_reviews', 2)
            );
    }
}
