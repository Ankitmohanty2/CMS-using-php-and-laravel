<?php

namespace App\Policies;

use App\Policies\Concerns\ChecksModulePermission;

class MeetingPolicy
{
    use ChecksModulePermission;

    protected function module(): string
    {
        return 'meetings';
    }
}
