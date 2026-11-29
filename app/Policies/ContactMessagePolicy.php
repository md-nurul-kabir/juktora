<?php

namespace App\Policies;

use App\Models\User;

class ContactMessagePolicy
{
    public function manage(User $user): bool
    {
        return $user->can('messages.manage');
    }
}
