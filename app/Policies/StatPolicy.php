<?php

namespace App\Policies;

class StatPolicy extends PermissionPolicy
{
    protected string $permission = 'pages.manage';
}
