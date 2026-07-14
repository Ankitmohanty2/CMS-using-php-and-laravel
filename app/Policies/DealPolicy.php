<?php

namespace App\Policies;

use App\Policies\Concerns\ChecksModulePermission;

class DealPolicy
{
    use ChecksModulePermission;

    protected function module(): string
    {
        return 'deals';
    }
}
