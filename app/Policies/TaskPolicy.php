<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user)
    {
        return $user->isAdmin() || $user->isManager() || $user->role === 'operator';
    }

    public function create(User $user)
    {
        return $user->isManager() || $user->isAdmin();
    }

    public function update(User $user, Task $task)
    {
        return $user->isManager() || $user->id === $task->assigned_to;
    }
}
