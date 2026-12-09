<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Marko',
            'email' => 'marko@loothub.test',
            'password' => 'password123',
        ]);

        $this->call([
            GameSeeder::class,
            ListingSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
