<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ListingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nicknames = ['ShadowCarry', 'NordicLoot', 'xVandalx', 'FrostMage77', 'BoostKing', 'LunaGG'];

        $sellers = collect($nicknames)->map(fn (string $nickname) => User::factory()->create([
            'name' => $nickname,
            'email' => Str::lower($nickname).'@loothub.test',
        ]));

        $games = Game::all();

        Listing::factory(40)
            ->recycle($sellers)
            ->recycle($games)
            ->create();
    }
}
