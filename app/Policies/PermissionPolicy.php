<?php

namespace App\Policies;

use App\Models\User;

/** Module policies grant every ability to holders of one permission. */
abstract class PermissionPolicy
{
    protected string $permission;

    public function viewAny(User $user): bool
    {
        return $user->can($this->permission);
    }

    public function view(User $user, mixed $model = null): bool
    {
        return $user->can($this->permission);
    }

    public function create(User $user): bool
    {
        return $user->can($this->permission);
    }

    public function update(User $user, mixed $model = null): bool
    {
        return $user->can($this->permission);
    }

    public function delete(User $user, mixed $model = null): bool
    {
        return $user->can($this->permission);
    }

    public function reorder(User $user): bool
    {
        return $user->can($this->permission);
    }

    public function manage(User $user): bool
    {
        return $user->can($this->permission);
    }
}
