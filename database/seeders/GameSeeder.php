<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = ['World of Warcraft', 'Counter-Strike 2', 'Valorant', 'League of Legends', 'Fortnite', 'Rocket League'];

        foreach ($games as $name) {
            Game::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }
    }
}
