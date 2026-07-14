<?php

namespace App\Services;

use App\Models\Company;
use App\Repositories\CompanyRepository;
use App\Services\Concerns\AppliesListingSort;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class CompanyService
{
    use AppliesListingSort;
    public function __construct(
        protected CompanyRepository $repository,
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->repository->query()
            ->with(['creator:id,name'])
            ->withCount(['customers', 'leads', 'deals']);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters, ['name', 'industry', 'status', 'created_at'], fn (Builder $builder) => $builder->latest());

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Company
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();

        return $this->repository->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Company|int $company, array $data): Company
    {
        /** @var Company $updated */
        $updated = $this->repository->update($company, $data);

        return $updated;
    }

    public function delete(Company|int $company): bool
    {
        return $this->repository->delete($company);
    }

    public function restore(Company|int $company): bool
    {
        return $this->repository->withTrashed()->restore($company);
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
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('industry', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['industry'])) {
            $query->where('industry', $filters['industry']);
        }

        if (! empty($filters['country'])) {
            $query->where('country', $filters['country']);
        }
    }
}
