<?php

namespace App\Services;

use App\Models\Contact;
use App\Services\Concerns\AppliesListingSort;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ContactService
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
        $query = Contact::query()
            ->with(['contactable', 'creator:id,name']);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters, ['first_name', 'last_name', 'email', 'created_at'], fn (Builder $builder) => $builder->latest());

        return $query->paginate($perPage);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Contact
    {
        $data['created_by'] = $data['created_by'] ?? auth()->id();

        if (! empty($data['is_primary'])) {
            $this->clearPrimaryFlag($data['contactable_type'], $data['contactable_id']);
        }

        return Contact::query()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Contact|int $contact, array $data): Contact
    {
        $record = $contact instanceof Contact
            ? $contact
            : Contact::query()->findOrFail($contact);

        if (! empty($data['is_primary'])) {
            $this->clearPrimaryFlag(
                $data['contactable_type'] ?? $record->contactable_type,
                $data['contactable_id'] ?? $record->contactable_id,
                $record->id
            );
        }

        $record->update($data);

        return $record->fresh(['contactable', 'creator:id,name']);
    }

    public function delete(Contact|int $contact): bool
    {
        $record = $contact instanceof Contact
            ? $contact
            : Contact::query()->findOrFail($contact);

        return (bool) $record->delete();
    }

    public function restore(Contact|int $contact): bool
    {
        $record = $contact instanceof Contact
            ? $contact
            : Contact::query()->withTrashed()->findOrFail($contact);

        return (bool) $record->restore();
    }

    protected function clearPrimaryFlag(string $contactableType, int $contactableId, ?int $exceptId = null): void
    {
        Contact::query()
            ->where('contactable_type', $contactableType)
            ->where('contactable_id', $contactableId)
            ->when($exceptId, fn (Builder $query) => $query->where('id', '!=', $exceptId))
            ->update(['is_primary' => false]);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    protected function applyFilters(Builder $query, array $filters): void
    {
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['contactable_type']) && ! empty($filters['contactable_id'])) {
            $query->where('contactable_type', $filters['contactable_type'])
                ->where('contactable_id', $filters['contactable_id']);
        }

        if (isset($filters['is_primary'])) {
            $query->where('is_primary', (bool) $filters['is_primary']);
        }
    }
}
