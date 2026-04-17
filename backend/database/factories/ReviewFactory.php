<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        $sentiments = ['positive', 'neutral', 'negative'];
        $sentiment  = fake()->randomElement($sentiments);

        $scoreMap = [
            'positive' => fake()->randomFloat(2, 0.6, 1.0),
            'neutral'  => fake()->randomFloat(2, 0.4, 0.6),
            'negative' => fake()->randomFloat(2, 0.0, 0.4),
        ];

        $allTopics = ['quality', 'price', 'delivery', 'support', 'design', 'performance'];

        return [
            'user_id'         => User::factory(),
            'title'           => fake()->sentence(4),
            'content'         => fake()->paragraph(3),
            'rating'          => fake()->numberBetween(1, 5),
            'sentiment'       => $sentiment,
            'sentiment_score' => $scoreMap[$sentiment],
            'topics'          => fake()->randomElements($allTopics, fake()->numberBetween(1, 3)),
            'analyzed_at'     => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function unanalyzed(): static
    {
        return $this->state([
            'sentiment'       => null,
            'sentiment_score' => null,
            'topics'          => null,
            'analyzed_at'     => null,
        ]);
    }
}
