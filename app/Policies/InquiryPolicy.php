<?php

namespace App\Policies;

class InquiryPolicy extends PermissionPolicy
{
    protected string $permission = 'inquiries.manage';
}
