<?php

namespace Tests\Feature;

use App\Events\OrderPlaced;
use App\Events\OrderStatusUpdated;
use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Notifications\OrderStatusNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_buy_a_listing(): void
    {
        Event::fake([OrderPlaced::class]);

        $buyer = User::factory()->create();
        $listing = Listing::factory()->create(['price' => 49.99]);

        $this->actingAs($buyer)
            ->post(route('orders.store', $listing))
            ->assertRedirect(route('orders.index'));

        $this->assertDatabaseHas('orders', [
            'listing_id' => $listing->id,
            'buyer_id' => $buyer->id,
            'price' => 49.99,
            'status' => 'pending',
        ]);
        $this->assertSame('sold', $listing->fresh()->status);

        Event::assertDispatched(OrderPlaced::class);
    }

    public function test_the_seller_is_emailed_when_their_listing_is_bought(): void
    {
        Notification::fake();

        $listing = Listing::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('orders.store', $listing));

        Notification::assertSentTo($listing->seller, NewOrderNotification::class);
    }

    public function test_users_cannot_buy_their_own_listing(): void
    {
        $listing = Listing::factory()->create();

        $this->actingAs($listing->seller)
            ->post(route('orders.store', $listing))
            ->assertForbidden();

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_a_sold_listing_cannot_be_bought_again(): void
    {
        $listing = Listing::factory()->create(['status' => 'sold']);

        $this->actingAs(User::factory()->create())
            ->post(route('orders.store', $listing))
            ->assertConflict();
    }

    public function test_the_seller_can_move_an_order_forward_and_the_buyer_is_notified(): void
    {
        Notification::fake();

        $listing = Listing::factory()->create(['status' => 'sold']);
        $order = Order::create([
            'listing_id' => $listing->id,
            'buyer_id' => User::factory()->create()->id,
            'price' => $listing->price,
        ]);

        $this->actingAs($listing->seller)->patch(route('orders.update', $order));
        $this->assertSame('in_progress', $order->fresh()->status);

        $this->actingAs($listing->seller)->patch(route('orders.update', $order));
        $this->assertSame('completed', $order->fresh()->status);

        Notification::assertSentToTimes($order->buyer, OrderStatusNotification::class, 2);
    }

    public function test_only_the_seller_can_update_an_order(): void
    {
        Event::fake([OrderStatusUpdated::class]);

        $listing = Listing::factory()->create(['status' => 'sold']);
        $buyer = User::factory()->create();
        $order = Order::create([
            'listing_id' => $listing->id,
            'buyer_id' => $buyer->id,
            'price' => $listing->price,
        ]);

        $this->actingAs($buyer)
            ->patch(route('orders.update', $order))
            ->assertForbidden();

        $this->assertSame('pending', $order->fresh()->status);
        Event::assertNotDispatched(OrderStatusUpdated::class);
    }

    public function test_the_orders_page_shows_purchases_and_sales(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('orders.index'))
            ->assertOk();
    }
}
