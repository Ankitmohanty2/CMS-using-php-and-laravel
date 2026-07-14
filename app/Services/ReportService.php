<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Customer>
     */
    public function customerReport(array $filters = []): Collection
    {
        $query = Customer::query()
            ->with(['company:id,name', 'assignedUser:id,name'])
            ->withCount(['deals', 'leads']);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()->get();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Lead>
     */
    public function leadReport(array $filters = []): Collection
    {
        $query = Lead::query()
            ->with(['owner:id,name', 'company:id,name', 'customer:id,name']);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['source'])) {
            $query->where('source', $filters['source']);
        }

        if (! empty($filters['owner_id'])) {
            $query->where('owner_id', $filters['owner_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()->get();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Deal>
     */
    public function salesReport(array $filters = []): Collection
    {
        $query = Deal::query()
            ->with(['customer:id,name', 'company:id,name', 'owner:id,name', 'lead:id,title']);

        if (! empty($filters['stage'])) {
            $query->where('stage', $filters['stage']);
        }

        if (! empty($filters['owner_id'])) {
            $query->where('owner_id', $filters['owner_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('stage')->orderBy('pipeline_order')->get();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Task>
     */
    public function taskReport(array $filters = []): Collection
    {
        $query = Task::query()
            ->with(['assignee:id,name', 'creator:id,name', 'taskable']);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->latest()->get();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Meeting>
     */
    public function meetingReport(array $filters = []): Collection
    {
        $query = Meeting::query()
            ->with(['organizer:id,name', 'meetingable', 'attendees:id,name']);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['organizer_id'])) {
            $query->where('organizer_id', $filters['organizer_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('starts_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('starts_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('starts_at')->get();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, object>
     */
    public function revenueReport(array $filters = []): Collection
    {
        $dateFrom = ! empty($filters['date_from'])
            ? Carbon::parse($filters['date_from'])
            : Carbon::now()->startOfYear();

        $dateTo = ! empty($filters['date_to'])
            ? Carbon::parse($filters['date_to'])
            : Carbon::now()->endOfYear();

        return Deal::query()
            ->select(
                DB::raw('DATE_FORMAT(won_at, "%Y-%m") as period'),
                DB::raw('COUNT(*) as deals_won'),
                DB::raw('SUM(expected_revenue) as total_revenue')
            )
            ->where('stage', 'won')
            ->whereNotNull('won_at')
            ->whereBetween('won_at', [$dateFrom, $dateTo])
            ->when(! empty($filters['owner_id']), fn (Builder $query) => $query->where('owner_id', $filters['owner_id']))
            ->groupBy('period')
            ->orderBy('period')
            ->get();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Collection<int, User>
     */
    public function performanceReport(array $filters = []): Collection
    {
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        return User::query()
            ->select('users.*')
            ->withCount([
                'leads as leads_count' => function (Builder $query) use ($dateFrom, $dateTo): void {
                    $this->applyDateRange($query, $dateFrom, $dateTo);
                },
                'deals as deals_count' => function (Builder $query) use ($dateFrom, $dateTo): void {
                    $this->applyDateRange($query, $dateFrom, $dateTo);
                },
                'deals as won_deals_count' => function (Builder $query) use ($dateFrom, $dateTo): void {
                    $query->where('stage', 'won');
                    $this->applyDateRange($query, $dateFrom, $dateTo, 'won_at');
                },
                'tasks as completed_tasks_count' => function (Builder $query) use ($dateFrom, $dateTo): void {
                    $query->where('status', 'completed');
                    $this->applyDateRange($query, $dateFrom, $dateTo, 'completed_at');
                },
            ])
            ->withSum([
                'deals as total_revenue' => function (Builder $query) use ($dateFrom, $dateTo): void {
                    $query->where('stage', 'won');
                    $this->applyDateRange($query, $dateFrom, $dateTo, 'won_at');
                },
            ], 'expected_revenue')
            ->where('status', 'active')
            ->orderByDesc('total_revenue')
            ->get();
    }

    protected function applyDateRange(
        Builder $query,
        ?string $dateFrom,
        ?string $dateTo,
        string $column = 'created_at'
    ): void {
        if ($dateFrom) {
            $query->whereDate($column, '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate($column, '<=', $dateTo);
        }
    }
}
