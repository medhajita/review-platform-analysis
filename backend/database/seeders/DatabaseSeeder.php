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
            'name'  => 'Admin',
            'email' => 'admin@example.com',
            'role'  => 'admin',
        ]);

        User::factory()->create([
            'name'  => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name'  => 'Med',
            'email' => 'med@example.com',
        ]);

        User::factory()->create([
            'name'  => 'Oumayma Mektane',
            'email' => 'oumayma.mektane@example.com',
        ]);

        User::factory()->create([
            'name'  => 'Israe El Hilali',
            'email' => 'israe.elhilali@example.com',
        ]);

        $this->call(ReviewSeeder::class);
    }
}
