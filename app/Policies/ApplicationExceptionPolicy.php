<?php

namespace App\Policies;

use App\Models\ApplicationException;
use App\Models\User;

class ApplicationExceptionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ApplicationException $exception): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, ApplicationException $exception): bool
    {
        return false;
    }

    public function delete(User $user, ApplicationException $exception): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}