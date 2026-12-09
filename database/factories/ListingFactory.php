<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(Listing::TYPES);

        $titles = [
            'account' => ['Level 80 account, full gear', 'Ranked-ready smurf account', 'Stacked account with rare skins', 'Fresh max-level account'],
            'item' => ['Legendary weapon skin', 'Rare mount', 'Limited-edition cosmetic bundle', 'Battle pass item pack'],
            'boost' => ['Rank boost to Diamond', 'Raid carry, full clear', 'Win boost, 10 games', 'Leveling boost 1 to 60'],
            'currency' => ['100k gold', '5000 V-Points', '1M credits', '2500 premium coins'],
        ];

        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'type' => $type,
            'title' => fake()->randomElement($titles[$type]),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 5, 250),
            'status' => 'active',
        ];
    }
}
