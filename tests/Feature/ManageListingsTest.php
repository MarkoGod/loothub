<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ManageListingsTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return [
            'game_id' => Game::factory()->create()->id,
            'type' => 'item',
            'title' => 'Updated rare mount',
            'description' => 'Delivered in-game by trade within 30 minutes.',
            'price' => 99.50,
            ...$overrides,
        ];
    }

    public function test_users_only_see_their_own_listings(): void
    {
        $user = User::factory()->create();
        Listing::factory(2)->for($user, 'seller')->create();
        Listing::factory()->create();

        $this->actingAs($user)
            ->get(route('listings.mine'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('listings/Mine')
                ->has('listings', 2)
            );
    }

    public function test_sellers_can_edit_their_listing(): void
    {
        $listing = Listing::factory()->create();

        $this->actingAs($listing->seller)
            ->get(route('listings.edit', $listing))
            ->assertOk();

        $this->actingAs($listing->seller)
            ->put(route('listings.update', $listing), $this->validData())
            ->assertRedirect(route('listings.mine'));

        $this->assertSame('Updated rare mount', $listing->fresh()->title);
    }

    public function test_users_cannot_edit_someone_elses_listing(): void
    {
        $listing = Listing::factory()->create();

        $this->actingAs(User::factory()->create())
            ->put(route('listings.update', $listing), $this->validData())
            ->assertForbidden();
    }

    public function test_sold_listings_cannot_be_edited_or_deleted(): void
    {
        $listing = Listing::factory()->create(['status' => 'sold']);

        $this->actingAs($listing->seller)
            ->put(route('listings.update', $listing), $this->validData())
            ->assertForbidden();

        $this->actingAs($listing->seller)
            ->delete(route('listings.destroy', $listing))
            ->assertForbidden();

        $this->assertModelExists($listing);
    }

    public function test_sellers_can_delete_their_listing(): void
    {
        $listing = Listing::factory()->create();

        $this->actingAs($listing->seller)
            ->delete(route('listings.destroy', $listing))
            ->assertRedirect(route('listings.mine'));

        $this->assertModelMissing($listing);
    }

    public function test_users_cannot_delete_someone_elses_listing(): void
    {
        $listing = Listing::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('listings.destroy', $listing))
            ->assertForbidden();

        $this->assertModelExists($listing);
    }
}
