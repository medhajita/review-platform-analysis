<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Review;
use App\Services\AnalysisService;

class ReviewController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = Review::query()->latest();
        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $reviews = $query->paginate(10);

        return response()->json($reviews);
    }

    public function store(StoreReviewRequest $request, AnalysisService $service)
    {
        $review = $request->user()->reviews()->create($request->validated());

        try {
            $result = $service->analyze($review->content);
            $review->update([
                'sentiment'       => $result['sentiment'],
                'sentiment_score' => $result['sentiment_score'],
                'score'           => $result['score'],
                'topics'          => $result['topics'],
                'analyzed_at'     => $result['analyzed_at'],
            ]);
            $review->refresh();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Auto-analysis failed on review creation', [
                'review_id' => $review->id,
                'error'     => $e->getMessage(),
            ]);
        }

        return response()->json($review, 201);
    }

    public function show(Review $review)
    {
        $this->authorize('view', $review);

        return response()->json($review);
    }

    public function update(UpdateReviewRequest $request, Review $review)
    {
        $this->authorize('update', $review);

        $review->update($request->validated());

        return response()->json($review);
    }

    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);

        $review->delete();

        return response()->json(null, 204);
    }
}
