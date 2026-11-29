<?php

namespace App\Policies;

class PricingPlanPolicy extends PermissionPolicy
{
    protected string $permission = 'pricing.manage';
}
