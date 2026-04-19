<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use App\Services\AnalysisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    // ── Auth ─────────────────────────────────────────────────────────────────

    public function test_register_returns_token(): void
    {
        $res = $this->postJson('/api/register', [
            'name'                  => 'Test User',
            'email'                 => 'test@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $res->assertStatus(201)->assertJsonStructure(['token']);
    }

    public function test_login_returns_token(): void
    {
        $user = User::factory()->create(['password' => bcrypt('secret123')]);

        $res = $this->postJson('/api/login', [
            'email'    => $user->email,
            'password' => 'secret123',
        ]);

        $res->assertOk()->assertJsonStructure(['token']);
    }

    public function test_login_rejects_wrong_password(): void
    {
        $user = User::factory()->create(['password' => bcrypt('correct')]);

        $this->postJson('/api/login', [
            'email'    => $user->email,
            'password' => 'wrong',
        ])->assertStatus(422);
    }

    // ── Reviews ──────────────────────────────────────────────────────────────

    public function test_reviews_index_requires_auth(): void
    {
        $this->getJson('/api/reviews')->assertUnauthorized();
    }

    public function test_reviews_index_returns_paginated_list(): void
    {
        $user = User::factory()->create();
        Review::factory()->count(3)->create(['user_id' => $user->id]);

        $this->actingAs($user, 'sanctum')->getJson('/api/reviews')
            ->assertOk()
            ->assertJsonStructure(['data', 'total']);
    }

    public function test_store_review_without_analysis(): void
    {
        // Mock service so no API key needed; store still succeeds even when analysis fails
        $this->instance(AnalysisService::class, $this->createMock(AnalysisService::class));

        $user = User::factory()->create();

        $res = $this->actingAs($user, 'sanctum')->postJson('/api/reviews', [
            'title'   => 'Great product',
            'content' => 'Really loved it.',
            'rating'  => 5,
        ]);

        $res->assertStatus(201)->assertJsonFragment(['title' => 'Great product']);
        $this->assertDatabaseHas('reviews', ['title' => 'Great product']);
    }

    public function test_show_review_belongs_to_user(): void
    {
        $user   = User::factory()->create();
        $review = Review::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user, 'sanctum')->getJson("/api/reviews/{$review->id}")
            ->assertOk()
            ->assertJsonFragment(['id' => $review->id]);
    }

    public function test_show_review_forbidden_for_other_user(): void
    {
        $owner  = User::factory()->create();
        $other  = User::factory()->create();
        $review = Review::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other, 'sanctum')->getJson("/api/reviews/{$review->id}")
            ->assertForbidden();
    }

    public function test_delete_review(): void
    {
        $user   = User::factory()->create();
        $review = Review::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user, 'sanctum')->deleteJson("/api/reviews/{$review->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    // ── Stats ────────────────────────────────────────────────────────────────

    public function test_stats_requires_auth(): void
    {
        $this->getJson('/api/stats')->assertUnauthorized();
    }

    public function test_stats_returns_expected_keys(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')->getJson('/api/stats')
            ->assertOk()
            ->assertJsonStructure(['total', 'analyzed', 'avg_sentiment_score', 'avg_rating', 'sentiments']);
    }

    // ── Analyze ──────────────────────────────────────────────────────────────

    public function test_analyze_updates_review(): void
    {
        $user   = User::factory()->create();
        $review = Review::factory()->unanalyzed()->create(['user_id' => $user->id]);

        $mock = $this->createMock(AnalysisService::class);
        $mock->method('analyze')->willReturn([
            'sentiment'       => 'positive',
            'sentiment_score' => 0.9,
            'score'           => 95,
            'topics'          => ['quality'],
            'analyzed_at'     => now()->toIso8601String(),
        ]);
        $this->instance(AnalysisService::class, $mock);

        $this->actingAs($user, 'sanctum')->postJson('/api/analyze', ['review_id' => $review->id])
            ->assertOk()
            ->assertJsonFragment(['sentiment' => 'positive']);
    }

    public function test_analyze_forbidden_for_other_user(): void
    {
        $owner  = User::factory()->create();
        $other  = User::factory()->create();
        $review = Review::factory()->unanalyzed()->create(['user_id' => $owner->id]);

        $mock = $this->createMock(AnalysisService::class);
        $mock->expects($this->never())->method('analyze');
        $this->instance(AnalysisService::class, $mock);

        $this->actingAs($other, 'sanctum')->postJson('/api/analyze', ['review_id' => $review->id])
            ->assertForbidden();
    }

    public function test_admin_can_view_users_stats(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        Review::factory()->count(2)->create([
            'user_id' => $user->id,
            'sentiment' => 'positive',
            'score' => 88,
        ]);

        $this->actingAs($admin, 'sanctum')->getJson('/api/admin/users')
            ->assertOk()
            ->assertJsonStructure([
                'summary' => ['total_users', 'admin_users', 'regular_users', 'total_reviews', 'analyzed_reviews'],
                'users' => [
                    '*' => [
                        'id',
                        'name',
                        'email',
                        'role',
                        'created_at',
                        'stats' => [
                            'total_reviews',
                            'analyzed_reviews',
                            'positive_reviews',
                            'neutral_reviews',
                            'negative_reviews',
                            'avg_score',
                            'avg_rating',
                            'last_review_at',
                        ],
                    ],
                ],
            ]);
    }

    public function test_regular_user_cannot_view_admin_users_stats(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user, 'sanctum')->getJson('/api/admin/users')
            ->assertForbidden();
    }
}
