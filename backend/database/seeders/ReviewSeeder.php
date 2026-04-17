<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $users->each(function (User $user) {
            // Analyzed reviews
            Review::factory(8)->create(['user_id' => $user->id]);

            // Pending analysis
            Review::factory(2)->unanalyzed()->create(['user_id' => $user->id]);
        });
    }
}
