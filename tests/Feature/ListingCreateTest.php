<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_create_form_can_be_rendered(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('listings.create'))
            ->assertOk();
    }

    public function test_users_can_publish_a_listing(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)
            ->post(route('listings.store'), [
                'game_id' => $game->id,
                'type' => 'boost',
                'title' => 'Rank boost to Diamond',
                'description' => 'Fast and safe boost, done within 48 hours.',
                'price' => 49.99,
            ])
            ->assertRedirect(route('listings.index'));

        $this->assertDatabaseHas('listings', [
            'user_id' => $user->id,
            'game_id' => $game->id,
            'title' => 'Rank boost to Diamond',
            'status' => 'active',
        ]);
    }

    public function test_invalid_listings_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('listings.store'), [
                'game_id' => 999,
                'type' => 'gold-farming',
                'title' => 'x',
                'description' => 'too short',
                'price' => 0,
            ])
            ->assertSessionHasErrors(['game_id', 'type', 'title', 'description', 'price']);

        $this->assertDatabaseCount('listings', 0);
    }
}
