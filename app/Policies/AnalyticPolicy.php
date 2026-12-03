<?php

namespace App\Policies;

use App\Models\Analytic;
use App\Models\User;

class AnalyticPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Analytic $analytic): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Analytic $analytic): bool
    {
        return false;
    }

    public function delete(User $user, Analytic $analytic): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}