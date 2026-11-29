<?php

namespace App\Policies;

class SitePagePolicy extends PermissionPolicy
{
    protected string $permission = 'pages.manage';
}
