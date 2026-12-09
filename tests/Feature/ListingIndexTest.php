<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ListingIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('listings.index'))->assertRedirect(route('login'));
    }

    public function test_verified_users_can_see_active_listings(): void
    {
        Listing::factory(3)->create();
        Listing::factory()->create(['status' => 'sold']);

        $this->actingAs(User::factory()->create())
            ->get(route('listings.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('listings/Index')
                ->has('listings.data', 3)
            );
    }

    public function test_listings_can_be_filtered_by_game_and_type(): void
    {
        $wow = Game::factory()->create(['name' => 'World of Warcraft', 'slug' => 'world-of-warcraft']);

        Listing::factory()->for($wow)->create(['type' => 'boost']);
        Listing::factory()->for($wow)->create(['type' => 'item']);
        Listing::factory()->create(['type' => 'boost']);

        $this->actingAs(User::factory()->create())
            ->get(route('listings.index', ['game' => 'world-of-warcraft', 'type' => 'boost']))
            ->assertInertia(fn (Assert $page) => $page->has('listings.data', 1));
    }
}
