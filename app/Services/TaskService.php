<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepository;
use App\Services\Concerns\AppliesListingSort;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class TaskService
{
    use AppliesListingSort;
    public function __construct(
        protected TaskRepository $repository,
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->repository->query()
            ->with(['assignee:id,name', 'creator:id,name', 'taskable']);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters, ['title', 'status', 'priority', 'deadline', 'created_at'], fn (Builder $builder) => $builder->latest());

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Task
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();

        return $this->repository->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Task|int $task, array $data): Task
    {
        if (($data['status'] ?? null) === 'completed' && ! isset($data['completed_at'])) {
            $data['completed_at'] = now();
        }

        /** @var Task $updated */
        $updated = $this->repository->update($task, $data);

        return $updated;
    }

    public function delete(Task|int $task): bool
    {
        return $this->repository->delete($task);
    }

    public function restore(Task|int $task): bool
    {
        return $this->repository->withTrashed()->restore($task);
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

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (! empty($filters['taskable_type']) && ! empty($filters['taskable_id'])) {
            $query->where('taskable_type', $filters['taskable_type'])
                ->where('taskable_id', $filters['taskable_id']);
        }

        if (! empty($filters['deadline_from'])) {
            $query->whereDate('deadline', '>=', $filters['deadline_from']);
        }

        if (! empty($filters['deadline_to'])) {
            $query->whereDate('deadline', '<=', $filters['deadline_to']);
        }
    }
}
