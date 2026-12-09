<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ListingShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_listing_page_shows_the_listing_seller_and_reviews(): void
    {
        $listing = Listing::factory()->create(['title' => 'Rare mount']);

        $sold = Listing::factory()->for($listing->seller, 'seller')->create(['status' => 'sold']);
        $order = Order::create([
            'listing_id' => $sold->id,
            'buyer_id' => User::factory()->create()->id,
            'price' => $sold->price,
            'status' => Order::COMPLETED,
        ]);
        $order->review()->create([
            'seller_id' => $listing->user_id,
            'buyer_id' => $order->buyer_id,
            'rating' => 4,
            'comment' => 'Solid seller',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('listings.show', $listing))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('listings/Show')
                ->where('listing.title', 'Rare mount')
                ->where('listing.can_buy', true)
                ->where('seller.rating', 4)
                ->where('seller.sales_count', 1)
                ->has('reviews', 1)
                ->where('reviews.0.comment', 'Solid seller')
            );
    }

    public function test_sellers_cannot_buy_their_own_listing_from_its_page(): void
    {
        $listing = Listing::factory()->create();

        $this->actingAs($listing->seller)
            ->get(route('listings.show', $listing))
            ->assertInertia(fn (Assert $page) => $page
                ->where('listing.is_own', true)
                ->where('listing.can_buy', false)
            );
    }

    public function test_a_sold_listing_cannot_be_bought_from_its_page(): void
    {
        $listing = Listing::factory()->create(['status' => 'sold']);

        $this->actingAs(User::factory()->create())
            ->get(route('listings.show', $listing))
            ->assertInertia(fn (Assert $page) => $page->where('listing.can_buy', false));
    }
}
