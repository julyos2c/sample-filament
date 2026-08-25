<?php

namespace App\Policies;

use App\Models\Teacher;
use App\Models\User;

class TeacherPolicy
{
    public function viewAny(User $user): bool { return $user->role === 'admin'; }
    public function view(User $user, Teacher $t): bool { return $user->role === 'admin'; }
    public function create(User $user): bool { return $user->role === 'admin'; }
    public function update(User $user, Teacher $t): bool { return $user->role === 'admin'; }
    public function delete(User $user, Teacher $t): bool { return $user->role === 'admin'; }

    // Defuses the cascade risk — hides Filament's bulk delete entirely
    public function deleteAny(User $user): bool { return false; }
}
