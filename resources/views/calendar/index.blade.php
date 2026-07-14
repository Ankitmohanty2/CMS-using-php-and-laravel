@extends('layouts.crm')

@section('title', 'Calendar')
@section('page-title', 'Calendar')
@section('page-subtitle', 'Meetings, tasks, follow-ups & birthdays')

@section('breadcrumb')
    <li class="breadcrumb-item active">Calendar</li>
@endsection

@section('page-actions')
    <form method="GET" class="d-flex gap-2 align-items-center">
        <input type="month" name="start" value="{{ \Carbon\Carbon::parse($start)->format('Y-m') }}" class="form-control form-control-sm" onchange="this.form.submit()">
    </form>
@endsection

@section('content')
@php
    $monthStart = \Carbon\Carbon::parse($start)->startOfMonth();
    $monthEnd = \Carbon\Carbon::parse($start)->endOfMonth();
    $eventsByDate = collect($events)->groupBy(fn($e) => \Carbon\Carbon::parse($e['start'])->toDateString());
    $daysInMonth = $monthStart->daysInMonth;
@endphp

<div class="card-soft p-3 mb-3">
    <div class="d-flex flex-wrap gap-3 small">
        <span><i class="bi bi-circle-fill text-primary me-1"></i> Meetings</span>
        <span><i class="bi bi-circle-fill text-success me-1"></i> Tasks</span>
        <span><i class="bi bi-circle-fill text-warning me-1"></i> Follow-ups</span>
        <span><i class="bi bi-circle-fill text-danger me-1"></i> Birthdays</span>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card-soft p-3">
            <h5 class="mb-3">{{ $monthStart->format('F Y') }}</h5>
            <div class="table-responsive">
                <table class="table table-bordered mb-0 calendar-grid">
                    <thead><tr class="text-center small text-muted"><th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr></thead>
                    <tbody>
                    @php $day = 1; $firstDow = $monthStart->dayOfWeek; @endphp
                    @for($week = 0; $week < 6 && $day <= $daysInMonth; $week++)
                        <tr>
                            @for($dow = 0; $dow < 7; $dow++)
                                @php
                                    $cellDay = ($week === 0 && $dow < $firstDow) ? null : ($day <= $daysInMonth ? $day : null);
                                    if ($cellDay) $day++;
                                    $dateKey = $cellDay ? $monthStart->copy()->day($cellDay)->toDateString() : null;
                                    $dayEvents = $dateKey ? ($eventsByDate[$dateKey] ?? collect()) : collect();
                                @endphp
                                <td class="align-top p-2" style="min-height:90px; width:14%">
                                    @if($cellDay)
                                        <div class="fw-semibold small mb-1">{{ $cellDay }}</div>
                                        @foreach($dayEvents->take(3) as $event)
                                            <a href="{{ $event['url'] ?? '#' }}" class="d-block small text-truncate mb-1" style="color:{{ $event['color'] ?? '#0d6efd' }}">{{ $event['title'] }}</a>
                                        @endforeach
                                        @if($dayEvents->count() > 3)<div class="small text-muted">+{{ $dayEvents->count() - 3 }} more</div>@endif
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endfor
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-soft p-3">
            <h5 class="mb-3">Upcoming Events</h5>
            <div class="list-group list-group-flush">
                @forelse(collect($events)->sortBy('start')->take(15) as $event)
                    <a href="{{ $event['url'] ?? '#' }}" class="list-group-item list-group-item-action px-0">
                        <div class="d-flex justify-content-between"><strong class="small">{{ $event['title'] }}</strong><span class="badge badge-soft">{{ ucfirst($event['type'] ?? 'event') }}</span></div>
                        <small class="text-muted">{{ \Carbon\Carbon::parse($event['start'])->format('M d, Y') }}</small>
                    </a>
                @empty
                    <p class="text-muted mb-0">No events this period.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>.calendar-grid td { height: 100px; vertical-align: top; }</style>
@endpush
