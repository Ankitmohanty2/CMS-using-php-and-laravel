<?php

namespace App\Policies;

use App\Policies\Concerns\ChecksModulePermission;

class NotePolicy
{
    use ChecksModulePermission;

    protected function module(): string
    {
        return 'notes';
    }
}
