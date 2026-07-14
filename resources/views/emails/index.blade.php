@extends('layouts.crm')

@section('title', 'Emails')
@section('page-title', 'Email History')
@section('page-subtitle', 'Sent emails and delivery status')

@section('breadcrumb')
    <li class="breadcrumb-item active">Emails</li>
@endsection

@section('page-actions')
    <a href="{{ route('emails.compose') }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Compose</a>
    <a href="{{ route('emails.templates.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-file-earmark-text me-1"></i>Templates</a>
@endsection

@section('content')
<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label small">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="To, subject..."></div>
        <div class="col-md-2"><label class="form-label small">Status</label>
            <select name="status" class="form-select form-select-sm"><option value="">All</option>@foreach(['sent','failed','queued'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm">Filter</button></div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>To</th><th>Subject</th><th>Template</th><th>Status</th><th>Sent By</th><th>Sent At</th></tr></thead>
            <tbody>
            @forelse($histories as $history)
                <tr>
                    <td>{{ $history->to_email }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($history->subject, 50) }}</td>
                    <td>{{ $history->template?->name ?? '—' }}</td>
                    <td><x-status-badge :status="$history->status" /></td>
                    <td>{{ $history->user?->name ?? '—' }}</td>
                    <td>{{ $history->sent_at?->format('M d, Y H:i') ?? $history->created_at?->format('M d, Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No email history.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($histories->hasPages())<div class="p-3 border-top">{{ $histories->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
