<?php

namespace App\Policies;

use App\Models\User;

class ProductCategoryPolicy
{
    public function manage(User $user): bool { return $user->can('product-categories.manage'); }
}
