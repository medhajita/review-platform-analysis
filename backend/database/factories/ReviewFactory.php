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
            'positive' => fake()->randomFloat(2, 0.2, 1.0),
            'neutral'  => fake()->randomFloat(2, -0.2, 0.2),
            'negative' => fake()->randomFloat(2, -1.0, -0.2),
        ];
        $sentimentScore = $scoreMap[$sentiment];
        $score = (int) round((($sentimentScore + 1) / 2) * 100);
        $score = max(0, min(100, $score));

        $allTopics = ['quality', 'price', 'delivery', 'support', 'design', 'performance'];

        return [
            'user_id'         => User::factory(),
            'title'           => fake()->sentence(4),
            'content'         => fake()->paragraph(3),
            'rating'          => fake()->numberBetween(1, 5),
            'sentiment'       => $sentiment,
            'sentiment_score' => $sentimentScore,
            'score'           => $score,
            'topics'          => fake()->randomElements($allTopics, fake()->numberBetween(1, 3)),
            'analyzed_at'     => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function unanalyzed(): static
    {
        return $this->state([
            'sentiment'       => null,
            'sentiment_score' => null,
            'score'           => null,
            'topics'          => null,
            'analyzed_at'     => null,
        ]);
    }
}
