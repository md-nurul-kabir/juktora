<?php

namespace App\Policies;

use App\Models\User;

class PostCategoryPolicy
{
    public function manage(User $user): bool { return $user->can('post-categories.manage'); }
}
