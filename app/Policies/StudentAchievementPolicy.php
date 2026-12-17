<?php

namespace App\Policies;

use App\Models\StudentAchievement;
use App\Models\User;

class StudentAchievementPolicy
{
    public function viewAny(User $user): bool { return $user->isAdmin(); }
    public function view(User $user, StudentAchievement $studentAchievement): bool { return $user->isAdmin(); }
    public function create(User $user): bool { return $user->isAdmin(); }
    public function update(User $user, StudentAchievement $studentAchievement): bool { return $user->isAdmin(); }
    public function delete(User $user, StudentAchievement $studentAchievement): bool { return $user->isAdmin(); }
}
