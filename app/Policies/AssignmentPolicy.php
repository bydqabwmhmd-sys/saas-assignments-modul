<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;

class AssignmentPolicy
{
    public function review(User $user, Assignment $assignment): bool
    {
        return $user->isInstructor() && $assignment->instructor_id === $user->id;
    }
}
