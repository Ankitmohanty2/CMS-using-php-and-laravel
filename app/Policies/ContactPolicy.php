<?php

namespace App\Policies;

use App\Policies\Concerns\ChecksModulePermission;

class ContactPolicy
{
    use ChecksModulePermission;

    protected function module(): string
    {
        return 'contacts';
    }
}
