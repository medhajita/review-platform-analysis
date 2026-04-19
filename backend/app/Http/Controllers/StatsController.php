<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $baseQuery = Review::query();
        if (! $user->isAdmin()) {
            $baseQuery->where('user_id', $user->id);
        }

        $total    = (clone $baseQuery)->count();
        $analyzed = (clone $baseQuery)->whereNotNull('analyzed_at')->count();

        $sentiments = (clone $baseQuery)
            ->whereNotNull('sentiment')
            ->select('sentiment', DB::raw('count(*) as count'))
            ->groupBy('sentiment')
            ->pluck('count', 'sentiment');

        $avgSentimentScore = (clone $baseQuery)->whereNotNull('sentiment_score')->avg('sentiment_score');
        $avgRating         = (clone $baseQuery)->whereNotNull('rating')->avg('rating');
        $avgAiScore        = (clone $baseQuery)->whereNotNull('score')->avg('score');

        $sentimentPercent = null;
        if ($total > 0) {
            $sentimentPercent = [
                'positive' => round((($sentiments['positive'] ?? 0) / $total) * 100, 1),
                'neutral'  => round((($sentiments['neutral'] ?? 0) / $total) * 100, 1),
                'negative' => round((($sentiments['negative'] ?? 0) / $total) * 100, 1),
            ];
        }

        $topicCounts = [];
        $topicsLists = (clone $baseQuery)->whereNotNull('topics')->get(['topics'])->pluck('topics');
        foreach ($topicsLists as $topics) {
            if (! is_array($topics)) {
                continue;
            }

            foreach ($topics as $topic) {
                $t = strtolower(trim((string) $topic));
                if ($t === '') {
                    continue;
                }
                $topicCounts[$t] = ($topicCounts[$t] ?? 0) + 1;
            }
        }
        arsort($topicCounts);
        $topTopics = [];
        foreach (array_slice($topicCounts, 0, 3, true) as $topic => $count) {
            $topTopics[] = ['topic' => $topic, 'count' => $count];
        }

        $recentReviews = (clone $baseQuery)
            ->latest()
            ->limit(5)
            ->get(['id', 'title', 'sentiment', 'sentiment_score', 'score', 'topics', 'created_at']);

        return response()->json([
            'total'              => $total,
            'analyzed'           => $analyzed,
            'avg_sentiment_score'=> $avgSentimentScore !== null ? round($avgSentimentScore, 2) : null,
            'avg_score'          => $avgAiScore !== null ? round($avgAiScore, 1) : null,
            'avg_rating'         => $avgRating !== null ? round($avgRating, 2) : null,
            'sentiments'         => $sentiments,
            'sentiment_percent'  => $sentimentPercent,
            'top_topics'         => $topTopics,
            'recent_reviews'     => $recentReviews,
        ]);
    }
}
