<?php

namespace App\Policies;

use App\Policies\Concerns\ChecksModulePermission;

class CustomerPolicy
{
    use ChecksModulePermission;

    protected function module(): string
    {
        return 'customers';
    }
}
