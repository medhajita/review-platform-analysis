<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = auth()->user()
            ->reviews()
            ->latest()
            ->paginate(10);

        return response()->json($reviews);
    }

    public function store(StoreReviewRequest $request)
    {
        $review = $request->user()->reviews()->create($request->validated());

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
