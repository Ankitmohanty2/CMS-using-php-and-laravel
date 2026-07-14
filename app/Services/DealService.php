<?php

namespace App\Services;

use App\Models\Deal;
use App\Repositories\DealRepository;
use App\Services\Concerns\AppliesListingSort;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class DealService
{
    use AppliesListingSort;
    public function __construct(
        protected DealRepository $repository,
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->repository->query()
            ->with(['customer:id,name', 'company:id,name', 'owner:id,name', 'lead:id,title']);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters, ['title', 'stage', 'expected_revenue', 'closing_date', 'created_at'], fn (Builder $builder) => $builder->orderBy('pipeline_order')->latest());

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Deal
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();

        if (! isset($data['pipeline_order'])) {
            $data['pipeline_order'] = $this->getNextPipelineOrder($data['stage'] ?? 'new');
        }

        return $this->repository->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Deal|int $deal, array $data): Deal
    {
        /** @var Deal $updated */
        $updated = $this->repository->update($deal, $data);

        return $updated;
    }

    public function delete(Deal|int $deal): bool
    {
        return $this->repository->delete($deal);
    }

    public function restore(Deal|int $deal): bool
    {
        return $this->repository->withTrashed()->restore($deal);
    }

    public function updateStage(Deal $deal, string $stage, ?int $order = null): Deal
    {
        return DB::transaction(function () use ($deal, $stage, $order): Deal {
            $previousStage = $deal->stage;

            $data = ['stage' => $stage];

            if ($order !== null) {
                $data['pipeline_order'] = $order;
            } else {
                $data['pipeline_order'] = $this->getNextPipelineOrder($stage);
            }

            if ($stage === 'won') {
                $data['won_at'] = now();
                $data['lost_at'] = null;
                $data['lost_reason'] = null;
                $data['probability'] = 100;
            } elseif ($stage === 'lost') {
                $data['lost_at'] = now();
                $data['won_at'] = null;
                $data['probability'] = 0;
            } else {
                $data['won_at'] = null;
                $data['lost_at'] = null;
                $data['lost_reason'] = null;
            }

            $updated = $this->repository->update($deal, $data);

            $this->activityLogger->log(
                'stage_changed',
                'deals',
                "Deal \"{$updated->title}\" moved from {$previousStage} to {$stage}",
                $updated,
                ['previous_stage' => $previousStage, 'new_stage' => $stage]
            );

            return $updated;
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
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['stage'])) {
            $query->where('stage', $filters['stage']);
        }

        if (! empty($filters['owner_id'])) {
            $query->where('owner_id', $filters['owner_id']);
        }

        if (! empty($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (! empty($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }

        if (! empty($filters['closing_from'])) {
            $query->whereDate('closing_date', '>=', $filters['closing_from']);
        }

        if (! empty($filters['closing_to'])) {
            $query->whereDate('closing_date', '<=', $filters['closing_to']);
        }
    }

    protected function getNextPipelineOrder(string $stage): int
    {
        $maxOrder = $this->repository->query()
            ->where('stage', $stage)
            ->max('pipeline_order');

        return ((int) $maxOrder) + 1;
    }
}
