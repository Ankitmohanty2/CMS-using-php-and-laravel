<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\ChecksModulePermission;

class UserPolicy
{
    use ChecksModulePermission;

    protected function module(): string
    {
        return 'users';
    }
}
