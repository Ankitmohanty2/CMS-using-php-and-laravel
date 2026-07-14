<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Customer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getStats(): array
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        $totalLeads = Lead::query()->count();
        $wonDeals = Deal::query()->where('stage', 'won')->count();
        $lostDeals = Deal::query()->where('stage', 'lost')->count();
        $closedDeals = $wonDeals + $lostDeals;

        return [
            'total_customers' => Customer::query()->count(),
            'total_leads' => $totalLeads,
            'todays_leads' => Lead::query()->whereDate('created_at', $today)->count(),
            'todays_meetings' => Meeting::query()
                ->whereDate('starts_at', $today)
                ->where('status', 'scheduled')
                ->count(),
            'pending_tasks' => Task::query()
                ->whereIn('status', ['pending', 'in_progress'])
                ->count(),
            'completed_tasks' => Task::query()
                ->where('status', 'completed')
                ->count(),
            'won_deals' => $wonDeals,
            'lost_deals' => $lostDeals,
            'monthly_revenue' => (float) Deal::query()
                ->where('stage', 'won')
                ->whereBetween('won_at', [$monthStart, $monthEnd])
                ->sum('expected_revenue'),
            'conversion_rate' => $closedDeals > 0
                ? round(($wonDeals / $closedDeals) * 100, 2)
                : 0.0,
            'recent_activities' => Activity::query()
                ->with('user:id,name,avatar')
                ->latest()
                ->limit(10)
                ->get(),
            'recent_leads' => Lead::query()
                ->with(['owner:id,name', 'company:id,name'])
                ->latest()
                ->limit(5)
                ->get(),
            'recent_customers' => Customer::query()
                ->with(['company:id,name', 'assignedUser:id,name'])
                ->latest()
                ->limit(5)
                ->get(),
            'upcoming_meetings' => Meeting::query()
                ->with(['organizer:id,name'])
                ->where('starts_at', '>=', now())
                ->where('status', 'scheduled')
                ->orderBy('starts_at')
                ->limit(5)
                ->get(),
            'monthly_leads_chart' => $this->getMonthlyLeadsChart(),
            'deals_by_stage' => $this->getDealsByStage(),
        ];
    }

    /**
     * @return array{labels: array<int, string>, data: array<int, int>}
     */
    protected function getMonthlyLeadsChart(): array
    {
        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->format('M Y');
            $data[] = Lead::query()
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    /**
     * @return array{labels: array<int, string>, data: array<int, int>}
     */
    protected function getDealsByStage(): array
    {
        $stages = ['new', 'qualified', 'proposal', 'negotiation', 'won', 'lost'];
        $counts = Deal::query()
            ->select('stage', DB::raw('COUNT(*) as count'))
            ->groupBy('stage')
            ->pluck('count', 'stage');

        return [
            'labels' => array_map('ucfirst', $stages),
            'data' => array_map(fn (string $stage) => (int) ($counts[$stage] ?? 0), $stages),
        ];
    }
}
