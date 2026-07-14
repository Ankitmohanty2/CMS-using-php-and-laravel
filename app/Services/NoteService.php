<?php

namespace App\Services;

use App\Models\Note;
use App\Services\Concerns\AppliesListingSort;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class NoteService
{
    use AppliesListingSort;
    public function __construct(
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Note::query()
            ->with(['user:id,name', 'notable']);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters, ['title', 'created_at'], fn (Builder $builder) => $builder->latest());

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Note
    {
        $data['user_id'] = $data['user_id'] ?? auth()->id();

        return Note::query()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Note|int $note, array $data): Note
    {
        $record = $note instanceof Note
            ? $note
            : Note::query()->findOrFail($note);

        $record->update($data);

        return $record->fresh(['user:id,name', 'notable']);
    }

    public function delete(Note|int $note): bool
    {
        $record = $note instanceof Note
            ? $note
            : Note::query()->findOrFail($note);

        return (bool) $record->delete();
    }

    public function restore(Note|int $note): bool
    {
        $record = $note instanceof Note
            ? $note
            : Note::query()->withTrashed()->findOrFail($note);

        return (bool) $record->restore();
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
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['notable_type']) && ! empty($filters['notable_id'])) {
            $query->where('notable_type', $filters['notable_type'])
                ->where('notable_id', $filters['notable_id']);
        }

        if (! empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['is_private'])) {
            $query->where('is_private', (bool) $filters['is_private']);
        }
    }
}
