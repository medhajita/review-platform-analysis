<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = $request->user()
            ->reviews()
            ->latest()
            ->paginate(10);

        return response()->json($reviews);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'rating'  => 'nullable|integer|min:1|max:5',
        ]);

        $review = $request->user()->reviews()->create($data);

        return response()->json($review, 201);
    }

    public function show(Request $request, Review $review)
    {
        if ($denied = $this->checkOwnership($review, $request->user())) {
            return $denied;
        }

        return response()->json($review);
    }

    public function update(Request $request, Review $review)
    {
        if ($denied = $this->checkOwnership($review, $request->user())) {
            return $denied;
        }

        $data = $request->validate([
            'title'   => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'rating'  => 'nullable|integer|min:1|max:5',
        ]);

        $review->update($data);

        return response()->json($review);
    }

    public function destroy(Request $request, Review $review)
    {
        if ($denied = $this->checkOwnership($review, $request->user())) {
            return $denied;
        }

        $review->delete();

        return response()->json(null, 204);
    }

    private function checkOwnership(Review $review, $user)
    {
        if ($review->user_id !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return null;
    }
}
