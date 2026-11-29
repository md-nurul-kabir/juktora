<?php

namespace App\Policies;

use App\Models\User;

class FaqPolicy
{
    public function manage(User $user): bool
    {
        return $user->can("faqs.manage");
    }
}
