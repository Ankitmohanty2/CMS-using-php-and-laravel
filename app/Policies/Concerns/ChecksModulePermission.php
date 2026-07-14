<?php

namespace App\Policies\Concerns;

use App\Models\User;

trait ChecksModulePermission
{
    abstract protected function module(): string;

    public function viewAny(User $user): bool
    {
        return $user->can($this->module().'.view');
    }

    public function view(User $user, mixed $model): bool
    {
        return $user->can($this->module().'.view');
    }

    public function create(User $user): bool
    {
        return $user->can($this->module().'.create');
    }

    public function update(User $user, mixed $model): bool
    {
        return $user->can($this->module().'.edit');
    }

    public function delete(User $user, mixed $model): bool
    {
        return $user->can($this->module().'.delete');
    }

    public function restore(User $user, mixed $model): bool
    {
        return $user->can($this->module().'.edit');
    }

    public function export(User $user): bool
    {
        return $user->can($this->module().'.export');
    }

    public function assign(User $user, mixed $model): bool
    {
        return $user->can($this->module().'.assign');
    }
}
