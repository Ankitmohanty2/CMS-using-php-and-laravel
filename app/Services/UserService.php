<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\Concerns\AppliesListingSort;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class UserService
{
    use AppliesListingSort;
    public function __construct(
        protected UserRepository $repository,
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->repository->query()
            ->with('roles:id,name');

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters, ['name', 'email', 'status', 'created_at'], fn (Builder $builder) => $builder->latest());

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): User
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->repository->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User|int $user, array $data): User
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        /** @var User $updated */
        $updated = $this->repository->update($user, $data);

        return $updated;
    }

    public function delete(User|int $user): bool
    {
        return $this->repository->delete($user);
    }

    public function restore(User|int $user): bool
    {
        return $this->repository->withTrashed()->restore($user);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    protected function applyFilters(Builder $query, array $filters): void
    {
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['role'])) {
            $query->whereHas('roles', function (Builder $builder) use ($filters): void {
                $builder->where('name', $filters['role']);
            });
        }
    }
}
