<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait HandlesListing
{
    protected function perPage(Request $request, int $default = 15): int
    {
        return min(max((int) $request->input('per_page', $default), 1), 100);
    }

    /**
     * @param  array<int, string>  $allowed
     * @return array<string, mixed>
     */
    protected function filters(Request $request, array $allowed): array
    {
        $filters = $request->only($allowed);

        if ($request->filled('sort')) {
            $filters['sort'] = $request->input('sort');
            $filters['direction'] = $request->input('direction', 'desc') === 'asc' ? 'asc' : 'desc';
        }

        return $filters;
    }
}
