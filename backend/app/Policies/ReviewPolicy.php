<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    private function isAdmin(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, Review $review): bool
    {
        return $this->isAdmin($user) || $user->id === $review->user_id;
    }

    public function update(User $user, Review $review): bool
    {
        return $this->isAdmin($user) || $user->id === $review->user_id;
    }

    public function delete(User $user, Review $review): bool
    {
        return $this->isAdmin($user) || $user->id === $review->user_id;
    }

    public function analyze(User $user, Review $review): bool
    {
        return $this->isAdmin($user) || $user->id === $review->user_id;
    }
}
