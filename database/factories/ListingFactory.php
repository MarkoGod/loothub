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

        $descriptions = [
            'account' => [
                "Hand-levelled account, never botted. Full email access is included, so you can change all the details after purchase. Delivered within 1 hour.",
                "Clean account with a strong ranked history and plenty of cosmetics. I'll transfer it to you and help you secure it with 2FA.",
                "Main account I no longer play on. Lots of rare skins and unlocks. Original email included, no recovery risk.",
            ],
            'item' => [
                "Delivered in-game by trade within 30 minutes of purchase. Send me your character name after you buy.",
                "Rare drop, hard to get these days. I'll meet you in-game for a safe trade. Happy to show screenshots first.",
                "Limited cosmetic that's no longer obtainable. Instant delivery during EU evening hours.",
            ],
            'boost' => [
                "Experienced high-rank player, 200+ completed orders. Offline mode, VPN to your region, and live progress updates on Discord.",
                "Fast and safe boost, usually finished within 24 to 48 hours. You can also play along with me instead of sharing your account.",
                "Self-play option available. Full refund if the target isn't reached. Streamed so you can watch the progress.",
            ],
            'currency' => [
                "Farmed by hand, no exploits. Delivered by trade or mail within 1 hour. Bulk discounts available, just message me.",
                "Safe delivery method, split into smaller trades so nothing gets flagged. Online most evenings.",
                "Instant delivery. I've sold currency for over two years without a single ban on a customer's account.",
            ],
        ];

        return [
            'user_id' => User::factory(),
            'game_id' => Game::factory(),
            'type' => $type,
            'title' => fake()->randomElement($titles[$type]),
            'description' => fake()->randomElement($descriptions[$type]),
            'price' => fake()->randomFloat(2, 5, 250),
            'status' => 'active',
        ];
    }
}
