<?php

namespace App\Policies;

use App\Policies\Concerns\ChecksModulePermission;

class TaskPolicy
{
    use ChecksModulePermission;

    protected function module(): string
    {
        return 'tasks';
    }
}
