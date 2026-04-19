<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    public function users(): JsonResponse
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $users = User::query()
            ->select(['id', 'name', 'email', 'role', 'created_at'])
            ->with([
                'reviews:id,user_id,sentiment,score,rating,analyzed_at,created_at',
            ])
            ->latest()
            ->get()
            ->map(function (User $user) {
                $reviews = $user->reviews;

                return [
                    'id'         => $user->id,
                    'name'       => $user->name,
                    'email'      => $user->email,
                    'role'       => $user->role,
                    'created_at' => $user->created_at,
                    'stats'      => [
                        'total_reviews'     => $reviews->count(),
                        'analyzed_reviews'  => $reviews->whereNotNull('analyzed_at')->count(),
                        'positive_reviews'  => $reviews->where('sentiment', 'positive')->count(),
                        'neutral_reviews'   => $reviews->where('sentiment', 'neutral')->count(),
                        'negative_reviews'  => $reviews->where('sentiment', 'negative')->count(),
                        'avg_score'         => $reviews->whereNotNull('score')->avg('score'),
                        'avg_rating'        => $reviews->whereNotNull('rating')->avg('rating'),
                        'last_review_at'    => $reviews->max('created_at'),
                    ],
                ];
            })
            ->values();

        return response()->json([
            'summary' => [
                'total_users'      => $users->count(),
                'admin_users'      => $users->where('role', 'admin')->count(),
                'regular_users'    => $users->where('role', 'user')->count(),
                'total_reviews'    => $users->sum('stats.total_reviews'),
                'analyzed_reviews' => $users->sum('stats.analyzed_reviews'),
            ],
            'users' => $users,
        ]);
    }
}
