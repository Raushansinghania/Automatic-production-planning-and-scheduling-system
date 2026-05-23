<?php

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;

class AttendancePolicy
{
    public function viewAny(User $user)
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function create(User $user)
    {
        return $user->isManager() || $user->isAdmin();
    }
}
