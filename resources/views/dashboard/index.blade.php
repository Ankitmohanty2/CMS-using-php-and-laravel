@extends('layouts.crm')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Overview of your sales pipeline and activity')

@section('content')
<div class="section-gap">
    <div class="row g-3">
        <div class="col-6 col-xl-3">
            <x-ui.stat label="Customers" :value="$stats['total_customers'] ?? 0" icon="bi-people" meta="Total accounts" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="Leads" :value="$stats['total_leads'] ?? 0" icon="bi-bullseye" :meta="($stats['todays_leads'] ?? 0).' today'" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="Revenue" :value="format_currency($stats['monthly_revenue'] ?? 0)" icon="bi-currency-rupee" meta="This month" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="Tasks" :value="$stats['pending_tasks'] ?? 0" icon="bi-check2-square" :meta="($stats['completed_tasks'] ?? 0).' completed'" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="Meetings" :value="$stats['todays_meetings'] ?? 0" icon="bi-camera-video" meta="Scheduled today" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="Won Deals" :value="$stats['won_deals'] ?? 0" icon="bi-trophy" meta="Closed won" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="Lost Deals" :value="$stats['lost_deals'] ?? 0" icon="bi-x-circle" meta="Closed lost" />
        </div>
        <div class="col-6 col-xl-3">
            <x-ui.stat label="Conversion" :value="($stats['conversion_rate'] ?? 0).'%'" icon="bi-graph-up-arrow" meta="Win rate" />
        </div>
    </div>
</div>

<div class="row g-3 section-gap">
    <div class="col-lg-8">
        <x-ui.card title="Leads" subtitle="Last 6 months">
            <canvas id="leadsChart" height="110"></canvas>
        </x-ui.card>
    </div>
    <div class="col-lg-4">
        <x-ui.card title="Deals by stage" subtitle="Pipeline distribution">
            <canvas id="dealsChart" height="180"></canvas>
        </x-ui.card>
    </div>
</div>

<div class="row g-3 section-gap">
    <div class="col-lg-4">
        <x-ui.card title="Recent leads" subtitle="Latest inbound opportunities">
            <x-slot:actions>
                <a href="{{ route('leads.index') }}" class="small text-accent">View all</a>
            </x-slot:actions>
            <div class="list-group list-group-flush">
                @forelse($stats['recent_leads'] ?? [] as $lead)
                    <a href="{{ route('leads.show', $lead) }}" class="list-group-item list-group-item-action px-0 border-0 border-bottom">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">{{ $lead->name }}</div>
                                <div class="small text-secondary-crm">{{ $lead->email }}</div>
                            </div>
                            <x-ui.badge :status="$lead->status" />
                        </div>
                    </a>
                @empty
                    <x-ui.empty title="No leads yet" description="New leads will appear here." icon="bi-bullseye" />
                @endforelse
            </div>
        </x-ui.card>
    </div>

    <div class="col-lg-4">
        <x-ui.card title="Recent customers" subtitle="Newest accounts">
            <x-slot:actions>
                <a href="{{ route('customers.index') }}" class="small text-accent">View all</a>
            </x-slot:actions>
            <div class="list-group list-group-flush">
                @forelse($stats['recent_customers'] ?? [] as $customer)
                    <a href="{{ route('customers.show', $customer) }}" class="list-group-item list-group-item-action px-0 border-0 border-bottom">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">{{ $customer->name }}</div>
                                <div class="small text-secondary-crm">{{ $customer->email }}</div>
                            </div>
                            <x-ui.badge :status="$customer->status" />
                        </div>
                    </a>
                @empty
                    <x-ui.empty title="No customers yet" description="New customers will appear here." icon="bi-people" />
                @endforelse
            </div>
        </x-ui.card>
    </div>

    <div class="col-lg-4">
        <x-ui.card title="Upcoming meetings" subtitle="Next scheduled sessions">
            <x-slot:actions>
                <a href="{{ route('meetings.index') }}" class="small text-accent">View all</a>
            </x-slot:actions>
            <div class="list-group list-group-flush">
                @forelse($stats['upcoming_meetings'] ?? [] as $meeting)
                    <a href="{{ route('meetings.show', $meeting) }}" class="list-group-item list-group-item-action px-0 border-0 border-bottom">
                        <div class="fw-semibold">{{ $meeting->title }}</div>
                        <div class="small text-secondary-crm">{{ $meeting->starts_at?->format('d M Y · H:i') }}</div>
                    </a>
                @empty
                    <x-ui.empty title="No upcoming meetings" description="Scheduled meetings will appear here." icon="bi-camera-video" />
                @endforelse
            </div>
        </x-ui.card>
    </div>
</div>

<x-ui.card title="Recent activity" subtitle="Latest actions across the CRM" :padding="false" class="section-gap p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Description</th>
                    <th>When</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['recent_activities'] ?? [] as $activity)
                    <tr>
                        <td class="fw-medium">{{ $activity->user?->name ?? 'System' }}</td>
                        <td><x-ui.badge status="new" :label="$activity->action" /></td>
                        <td class="text-secondary-crm">{{ $activity->module }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($activity->description, 60) }}</td>
                        <td class="text-secondary-crm">{{ $activity->created_at?->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <x-ui.empty title="No activity yet" description="User actions will be logged here." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-ui.card>
@endsection

@push('scripts')
<script>
const leadsChart = @json($stats['monthly_leads_chart'] ?? ['labels' => [], 'data' => []]);
const dealsChart = @json($stats['deals_by_stage'] ?? ['labels' => [], 'data' => []]);

Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
Chart.defaults.color = '#6B7280';
Chart.defaults.borderColor = '#E5E7EB';

new Chart(document.getElementById('leadsChart'), {
    type: 'line',
    data: {
        labels: leadsChart.labels || [],
        datasets: [{
            label: 'Leads',
            data: leadsChart.data || [],
            borderColor: '#2563EB',
            backgroundColor: 'rgba(37, 99, 235, 0.08)',
            fill: true,
            tension: 0.35,
            borderWidth: 2,
            pointRadius: 3,
            pointBackgroundColor: '#2563EB'
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#F3F4F6' } },
            x: { grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('dealsChart'), {
    type: 'doughnut',
    data: {
        labels: dealsChart.labels || [],
        datasets: [{
            data: dealsChart.data || [],
            backgroundColor: ['#111827', '#2563EB', '#374151', '#F59E0B', '#22C55E', '#EF4444'],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        cutout: '68%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 10, usePointStyle: true, padding: 14 }
            }
        }
    }
});
</script>
@endpush
