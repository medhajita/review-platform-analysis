<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $total    = $user->reviews()->count();
        $analyzed = $user->reviews()->whereNotNull('analyzed_at')->count();

        $sentiments = $user->reviews()
            ->whereNotNull('sentiment')
            ->select('sentiment', DB::raw('count(*) as count'))
            ->groupBy('sentiment')
            ->pluck('count', 'sentiment');

        $avgScore  = $user->reviews()->whereNotNull('sentiment_score')->avg('sentiment_score');
        $avgRating = $user->reviews()->whereNotNull('rating')->avg('rating');

        return response()->json([
            'total'              => $total,
            'analyzed'           => $analyzed,
            'avg_sentiment_score'=> $avgScore !== null ? round($avgScore, 2) : null,
            'avg_rating'         => $avgRating !== null ? round($avgRating, 2) : null,
            'sentiments'         => $sentiments,
        ]);
    }
}
