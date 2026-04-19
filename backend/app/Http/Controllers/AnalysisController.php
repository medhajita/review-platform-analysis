<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Services\AnalysisService;
use Illuminate\Http\Request;

class AnalysisController extends Controller
{
    public function analyze(Request $request, AnalysisService $service)
    {
        if ($request->filled('review_id')) {
            $request->validate(['review_id' => 'required|integer|exists:reviews,id']);

            $review = Review::findOrFail($request->review_id);

            $this->authorize('analyze', $review);

            $result = $service->analyze($review->content);

            $review->update([
                'sentiment'       => $result['sentiment'],
                'sentiment_score' => $result['sentiment_score'],
                'score'           => $result['score'],
                'topics'          => $result['topics'],
                'analyzed_at'     => $result['analyzed_at'],
            ]);

            return response()->json($review->fresh()->only(['id', 'title', 'sentiment', 'sentiment_score', 'score', 'topics', 'analyzed_at']));
        }

        $data = $request->validate(['text' => 'required|string']);
        $result = $service->analyze($data['text']);

        return response()->json([
            'sentiment'       => $result['sentiment'],
            'sentiment_score' => $result['sentiment_score'],
            'score'           => $result['score'],
            'topics'          => $result['topics'],
            'analyzed_at'     => $result['analyzed_at'],
        ]);
    }
}
