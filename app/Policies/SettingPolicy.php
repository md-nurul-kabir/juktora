<?php

namespace App\Policies;

class SettingPolicy extends PermissionPolicy
{
    protected string $permission = 'settings.manage';
}
