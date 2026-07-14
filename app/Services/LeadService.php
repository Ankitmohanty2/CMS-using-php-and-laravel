<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Lead;
use App\Repositories\LeadRepository;
use App\Services\Concerns\AppliesListingSort;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class LeadService
{
    use AppliesListingSort;
    public function __construct(
        protected LeadRepository $repository,
        protected CustomerService $customerService,
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->repository->query()
            ->with(['owner:id,name', 'company:id,name', 'customer:id,name']);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters, ['title', 'name', 'status', 'follow_up_date', 'created_at'], fn (Builder $builder) => $builder->latest());

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Lead
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();

        return $this->repository->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Lead|int $lead, array $data): Lead
    {
        /** @var Lead $updated */
        $updated = $this->repository->update($lead, $data);

        return $updated;
    }

    public function delete(Lead|int $lead): bool
    {
        return $this->repository->delete($lead);
    }

    public function restore(Lead|int $lead): bool
    {
        return $this->repository->withTrashed()->restore($lead);
    }

    /**
     * @param  array<string, mixed>  $additionalData
     */
    public function convertToCustomer(Lead $lead, array $additionalData = []): Customer
    {
        return DB::transaction(function () use ($lead, $additionalData): Customer {
            if ($lead->converted_at !== null && $lead->customer_id !== null) {
                return $lead->customer ?? Customer::query()->findOrFail($lead->customer_id);
            }

            $customerData = array_merge([
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'company_id' => $lead->company_id,
                'status' => 'active',
                'source' => $lead->source,
                'assigned_to' => $lead->owner_id,
                'notes' => $lead->notes,
                'created_by' => auth()->id(),
            ], $additionalData);

            $customer = $this->customerService->create($customerData);

            $this->repository->update($lead, [
                'customer_id' => $customer->id,
                'converted_at' => now(),
                'status' => 'won',
            ]);

            $this->activityLogger->log(
                'converted',
                'leads',
                "Lead \"{$lead->title}\" converted to customer \"{$customer->name}\"",
                $lead,
                ['customer_id' => $customer->id]
            );

            return $customer;
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    protected function applyFilters(Builder $query, array $filters): void
    {
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['source'])) {
            $query->where('source', $filters['source']);
        }

        if (! empty($filters['owner_id'])) {
            $query->where('owner_id', $filters['owner_id']);
        }

        if (! empty($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }

        if (isset($filters['converted'])) {
            $filters['converted']
                ? $query->whereNotNull('converted_at')
                : $query->whereNull('converted_at');
        }

        if (! empty($filters['follow_up_date'])) {
            $query->whereDate('follow_up_date', $filters['follow_up_date']);
        }
    }
}
