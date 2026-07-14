<?php

namespace App\Services\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait AppliesListingSort
{
    /**
     * @param  array<string, mixed>  $filters
     * @param  array<int, string>  $allowedSorts
     */
    protected function applySorting(Builder $query, array $filters, array $allowedSorts, ?callable $default = null): void
    {
        if (! empty($filters['sort']) && in_array($filters['sort'], $allowedSorts, true)) {
            $query->orderBy($filters['sort'], $filters['direction'] ?? 'desc');

            return;
        }

        if ($default) {
            $default($query);
        }
    }
}
