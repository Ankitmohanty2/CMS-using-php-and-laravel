<?php

namespace App\Services;

use App\Models\Meeting;
use App\Repositories\MeetingRepository;
use App\Services\Concerns\AppliesListingSort;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class MeetingService
{
    use AppliesListingSort;
    public function __construct(
        protected MeetingRepository $repository,
        protected ActivityLogger $activityLogger,
    ) {
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->repository->query()
            ->with(['organizer:id,name', 'creator:id,name', 'meetingable', 'attendees:id,name']);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters, ['title', 'starts_at', 'status', 'created_at'], fn (Builder $builder) => $builder->orderBy('starts_at'));

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Meeting
    {
        $attendeeIds = $data['attendee_ids'] ?? [];
        unset($data['attendee_ids']);

        $data['created_by'] = $data['created_by'] ?? auth()->id();
        $data['organizer_id'] = $data['organizer_id'] ?? auth()->id();

        return DB::transaction(function () use ($data, $attendeeIds): Meeting {
            /** @var Meeting $meeting */
            $meeting = $this->repository->create($data);

            if ($attendeeIds !== []) {
                $meeting->attendees()->sync($attendeeIds);
            }

            return $meeting->load(['organizer:id,name', 'attendees:id,name']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Meeting|int $meeting, array $data): Meeting
    {
        $attendeeIds = $data['attendee_ids'] ?? null;
        unset($data['attendee_ids']);

        return DB::transaction(function () use ($meeting, $data, $attendeeIds): Meeting {
            /** @var Meeting $updated */
            $updated = $this->repository->update($meeting, $data);

            if ($attendeeIds !== null) {
                $updated->attendees()->sync($attendeeIds);
            }

            return $updated->load(['organizer:id,name', 'attendees:id,name']);
        });
    }

    public function delete(Meeting|int $meeting): bool
    {
        return $this->repository->delete($meeting);
    }

    public function restore(Meeting|int $meeting): bool
    {
        return $this->repository->withTrashed()->restore($meeting);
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
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['organizer_id'])) {
            $query->where('organizer_id', $filters['organizer_id']);
        }

        if (! empty($filters['meetingable_type']) && ! empty($filters['meetingable_id'])) {
            $query->where('meetingable_type', $filters['meetingable_type'])
                ->where('meetingable_id', $filters['meetingable_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('starts_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('starts_at', '<=', $filters['date_to']);
        }

        if (! empty($filters['upcoming'])) {
            $query->where('starts_at', '>=', now());
        }
    }
}
