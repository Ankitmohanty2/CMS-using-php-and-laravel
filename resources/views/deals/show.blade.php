@extends('layouts.crm')

@section('title', $deal->title)
@section('page-title', $deal->title)
@section('page-subtitle', 'Deal details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('deals.index') }}">Deals</a></li>
    <li class="breadcrumb-item active">{{ $deal->title }}</li>
@endsection

@section('page-actions')
    <a href="{{ route('deals.edit', $deal) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <form action="{{ route('deals.destroy', $deal) }}" method="POST" class="d-inline">@csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-soft p-3">
            <h5 class="mb-3">Overview</h5>
            <dl class="row mb-0 small">
                <dt class="col-5 text-muted">Stage</dt><dd class="col-7"><x-status-badge :status="$deal->stage" /></dd>
                <dt class="col-5 text-muted">Expected Revenue</dt><dd class="col-7">{{ $deal->expected_revenue ? format_currency($deal->expected_revenue) : '—' }}</dd>
                <dt class="col-5 text-muted">Probability</dt><dd class="col-7">{{ $deal->probability ?? 0 }}%</dd>
                <dt class="col-5 text-muted">Closing Date</dt><dd class="col-7">{{ $deal->closing_date?->format('M d, Y') ?? '—' }}</dd>
                <dt class="col-5 text-muted">Customer</dt><dd class="col-7">@if($deal->customer)<a href="{{ route('customers.show', $deal->customer) }}">{{ $deal->customer->name }}</a>@else — @endif</dd>
                <dt class="col-5 text-muted">Company</dt><dd class="col-7">@if($deal->company)<a href="{{ route('companies.show', $deal->company) }}">{{ $deal->company->name }}</a>@else — @endif</dd>
                <dt class="col-5 text-muted">Lead</dt><dd class="col-7">@if($deal->lead)<a href="{{ route('leads.show', $deal->lead) }}">{{ $deal->lead->title }}</a>@else — @endif</dd>
                <dt class="col-5 text-muted">Owner</dt><dd class="col-7">{{ $deal->owner?->name ?? '—' }}</dd>
                @if($deal->lost_reason)<dt class="col-5 text-muted">Lost Reason</dt><dd class="col-7">{{ $deal->lost_reason }}</dd>@endif
                @if($deal->won_at)<dt class="col-5 text-muted">Won At</dt><dd class="col-7">{{ $deal->won_at->format('M d, Y') }}</dd>@endif
                @if($deal->lost_at)<dt class="col-5 text-muted">Lost At</dt><dd class="col-7">{{ $deal->lost_at->format('M d, Y') }}</dd>@endif
            </dl>
            @if($deal->description)<hr><p class="small mb-0">{{ $deal->description }}</p>@endif
        </div>
    </div>
</div>
@endsection
