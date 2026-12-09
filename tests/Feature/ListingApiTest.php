<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Listing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_api_returns_active_listings_as_json(): void
    {
        Listing::factory(2)->create();
        Listing::factory()->create(['status' => 'sold']);

        $this->getJson('/api/listings')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure([
                'data' => [['id', 'title', 'type', 'price', 'currency', 'game' => ['name', 'slug'], 'seller']],
                'meta' => ['current_page', 'total'],
            ]);
    }

    public function test_the_api_can_filter_by_game(): void
    {
        $cs2 = Game::factory()->create(['slug' => 'counter-strike-2']);
        Listing::factory()->for($cs2)->create();
        Listing::factory()->create();

        $this->getJson('/api/listings?game=counter-strike-2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.game.slug', 'counter-strike-2');
    }

    public function test_a_single_listing_can_be_fetched(): void
    {
        $listing = Listing::factory()->create(['title' => 'Rare mount']);

        $this->getJson("/api/listings/{$listing->id}")
            ->assertOk()
            ->assertJsonPath('data.title', 'Rare mount');
    }

    public function test_invalid_filters_return_a_validation_error(): void
    {
        $this->getJson('/api/listings?type=gold-farming')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('type');
    }
}
