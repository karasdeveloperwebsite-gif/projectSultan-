<?php

namespace App\Policies;

use App\Models\CustomerReview;
use App\Models\User;

class CustomerReviewPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, CustomerReview $customerReview): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, CustomerReview $customerReview): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, CustomerReview $customerReview): bool
    {
        return $user->isAdmin();
    }
}
