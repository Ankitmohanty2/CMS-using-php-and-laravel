<?php

namespace App\Services;

use App\Models\Customer;
use App\Repositories\CustomerRepository;
use App\Services\Concerns\AppliesListingSort;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class CustomerService
{
    use AppliesListingSort;
    public function __construct(
        protected CustomerRepository $repository,
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->repository->query()
            ->with(['company:id,name', 'assignedUser:id,name', 'creator:id,name']);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters, ['name', 'email', 'status', 'created_at'], fn (Builder $builder) => $builder->latest());

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Customer
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();

        return $this->repository->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Customer|int $customer, array $data): Customer
    {
        /** @var Customer $updated */
        $updated = $this->repository->update($customer, $data);

        return $updated;
    }

    public function delete(Customer|int $customer): bool
    {
        return $this->repository->delete($customer);
    }

    public function restore(Customer|int $customer): bool
    {
        return $this->repository->withTrashed()->restore($customer);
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

        if (! empty($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }

        if (! empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (! empty($filters['source'])) {
            $query->where('source', $filters['source']);
        }

        if (! empty($filters['country'])) {
            $query->where('country', $filters['country']);
        }
    }
}
