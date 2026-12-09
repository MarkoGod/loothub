<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sellers = User::factory(5)->create();
        $games = Game::all();

        Listing::factory(40)
            ->recycle($sellers)
            ->recycle($games)
            ->create();
    }
}
