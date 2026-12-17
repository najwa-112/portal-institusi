<?php

namespace App\Policies;

use App\Models\StudyProgram;
use App\Models\User;

class StudyProgramPolicy
{
    public function viewAny(User $user): bool { return $user->isAdmin(); }
    public function view(User $user, StudyProgram $studyProgram): bool { return $user->isAdmin(); }
    public function create(User $user): bool { return $user->isAdmin(); }
    public function update(User $user, StudyProgram $studyProgram): bool { return $user->isAdmin(); }
    public function delete(User $user, StudyProgram $studyProgram): bool { return $user->isAdmin(); }
}
