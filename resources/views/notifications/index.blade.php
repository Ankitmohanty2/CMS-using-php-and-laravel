@extends('layouts.crm')

@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('page-subtitle', 'Your recent alerts')

@section('breadcrumb')
    <li class="breadcrumb-item active">Notifications</li>
@endsection

@section('page-actions')
    <form action="{{ route('notifications.read-all') }}" method="POST" class="d-inline">@csrf
        <button type="submit" class="btn btn-outline-primary btn-sm"><i class="bi bi-check-lg-double me-1"></i>Mark All Read</button>
    </form>
@endsection

@section('content')
<div class="card-soft">
    <div class="list-group list-group-flush">
        @forelse($notifications as $notification)
            @php $data = $notification->data; @endphp
            <div class="list-group-item px-3 py-3 {{ $notification->read_at ? '' : 'bg-light' }}">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $data['title'] ?? ($data['message'] ?? 'Notification') }}</div>
                        <p class="small text-muted mb-1">{{ $data['body'] ?? ($data['message'] ?? '') }}</p>
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                    <div class="d-flex gap-1">
                        @if(!$notification->read_at)
                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">@csrf
                                <button type="submit" class="btn btn-outline-success btn-sm">Mark read</button>
                            </form>
                        @else
                            <span class="badge text-bg-success">Read</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="p-4 text-center text-muted">No notifications.</div>
        @endforelse
    </div>
    @if($notifications->hasPages())<div class="p-3 border-top">{{ $notifications->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
