@extends('layouts.crm')

@section('title', $meeting->title)
@section('page-title', $meeting->title)
@section('page-subtitle', $meeting->starts_at?->format('M d, Y H:i'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('meetings.index') }}">Meetings</a></li>
    <li class="breadcrumb-item active">{{ $meeting->title }}</li>
@endsection

@section('page-actions')
    <a href="{{ route('meetings.edit', $meeting) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="d-inline">@csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-soft p-3">
            <h5 class="mb-3">Meeting Details</h5>
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">Status</dt><dd class="col-7"><x-status-badge :status="$meeting->status" /></dd>
                <dt class="col-5 text-muted">Starts</dt><dd class="col-7">{{ $meeting->starts_at?->format('M d, Y H:i') }}</dd>
                <dt class="col-5 text-muted">Ends</dt><dd class="col-7">{{ $meeting->ends_at?->format('M d, Y H:i') ?? '—' }}</dd>
                <dt class="col-5 text-muted">Organizer</dt><dd class="col-7">{{ $meeting->organizer?->name ?? '—' }}</dd>
                <dt class="col-5 text-muted">Location</dt><dd class="col-7">{{ $meeting->location ?? '—' }}</dd>
                @if($meeting->google_meet_link)<dt class="col-5 text-muted">Google Meet</dt><dd class="col-7"><a href="{{ $meeting->google_meet_link }}" target="_blank">Join meeting</a></dd>@endif
                @if($meeting->zoom_link)<dt class="col-5 text-muted">Zoom</dt><dd class="col-7"><a href="{{ $meeting->zoom_link }}" target="_blank">Join meeting</a></dd>@endif
                <dt class="col-5 text-muted">Linked To</dt><dd class="col-7">@if($meeting->meetingable){{ class_basename($meeting->meetingable_type) }} — {{ $meeting->meetingable->name ?? $meeting->meetingable->title ?? '' }}@else — @endif</dd>
            </dl>
            @if($meeting->description)<hr><p class="small mb-0">{{ $meeting->description }}</p>@endif
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-soft p-3">
            <h5 class="mb-3">Attendees</h5>
            @forelse($meeting->attendees as $attendee)
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span>{{ $attendee->name }}</span>
                    <span class="badge badge-soft">{{ $attendee->pivot->status ?? 'invited' }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">No attendees listed.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
