<?php

namespace App\Policies;

use App\Policies\Concerns\ChecksModulePermission;

class LeadPolicy
{
    use ChecksModulePermission;

    protected function module(): string
    {
        return 'leads';
    }
}
