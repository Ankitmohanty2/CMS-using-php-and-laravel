@extends('layouts.crm')

@section('title', 'Deals')
@section('page-title', 'Deals')
@section('page-subtitle', 'Sales pipeline & opportunities')

@section('breadcrumb')
    <li class="breadcrumb-item active">Deals</li>
@endsection

@section('page-actions')
    <div class="btn-group btn-group-sm">
        <a href="{{ route('deals.index', ['view' => 'kanban']) }}" class="btn {{ ($view ?? request('view','kanban')) === 'kanban' ? 'btn-primary' : 'btn-outline-primary' }}"><i class="bi bi-kanban me-1"></i>Kanban</a>
        <a href="{{ route('deals.index', ['view' => 'list']) }}" class="btn {{ ($view ?? request('view')) === 'list' || isset($deals) ? 'btn-primary' : 'btn-outline-primary' }}"><i class="bi bi-list me-1"></i>List</a>
    </div>
    <a href="{{ route('deals.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Deal</a>
@endsection

@section('content')
@php
    $users = \App\Models\User::orderBy('name')->get(['id','name']);
    $stageLabels = ['new'=>'New','qualified'=>'Qualified','proposal'=>'Proposal','negotiation'=>'Negotiation','won'=>'Won','lost'=>'Lost'];
    $stageColors = ['new'=>'primary','qualified'=>'info','proposal'=>'warning','negotiation'=>'warning','won'=>'success','lost'=>'danger'];
@endphp

<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <input type="hidden" name="view" value="{{ $view ?? request('view', 'kanban') }}">
        <div class="col-md-3"><label class="form-label small">Search</label><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">Owner</label>
            <select name="owner_id" class="form-select form-select-sm"><option value="">All</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(request('owner_id')==$u->id)>{{ $u->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm">Filter</button></div>
    </form>
</div>

@if(isset($dealsByStage))
    <div class="kanban-board" id="dealsKanban">
        @foreach($stages as $stage)
            <div class="kanban-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 text-capitalize">{{ $stageLabels[$stage] ?? $stage }}</h6>
                    <span class="badge text-bg-{{ $stageColors[$stage] ?? 'secondary' }}">{{ count($dealsByStage[$stage] ?? []) }}</span>
                </div>
                <div class="kanban-list" data-stage="{{ $stage }}">
                    @foreach($dealsByStage[$stage] ?? [] as $deal)
                        <div class="kanban-card" data-deal-id="{{ $deal->id }}">
                            <a href="{{ route('deals.show', $deal) }}" class="fw-semibold text-decoration-none d-block mb-1">{{ $deal->title }}</a>
                            <div class="small text-muted mb-1">{{ $deal->customer?->name ?? $deal->company?->name ?? 'No account' }}</div>
                            <div class="d-flex justify-content-between align-items-center small">
                                <span class="fw-semibold text-success">{{ $deal->expected_revenue ? format_currency($deal->expected_revenue) : '—' }}</span>
                                <span>{{ $deal->probability ?? 0 }}%</span>
                            </div>
                            @if($deal->closing_date)
                                <div class="small text-muted mt-1"><i class="bi bi-calendar3 me-1"></i>{{ $deal->closing_date->format('M d') }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="card-soft">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Title</th><th>Stage</th><th>Customer</th><th>Owner</th><th>Revenue</th><th>Closing</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($deals as $deal)
                    <tr>
                        <td><a href="{{ route('deals.show', $deal) }}" class="fw-semibold text-decoration-none">{{ $deal->title }}</a></td>
                        <td><x-status-badge :status="$deal->stage" /></td>
                        <td>{{ $deal->customer?->name ?? '—' }}</td>
                        <td>{{ $deal->owner?->name ?? '—' }}</td>
                        <td>{{ $deal->expected_revenue ? format_currency($deal->expected_revenue) : '—' }}</td>
                        <td>{{ $deal->closing_date?->format('M d, Y') ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('deals.show', $deal) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('deals.edit', $deal) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('deals.destroy', $deal) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No deals found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($deals->hasPages())<div class="p-3 border-top">{{ $deals->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
    </div>
@endif
@endsection

@push('scripts')
@if(isset($dealsByStage))
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    document.querySelectorAll('.kanban-list').forEach(function (list) {
        new Sortable(list, {
            group: 'deals',
            animation: 150,
            draggable: '.kanban-card',
            onEnd: function (evt) {
                const card = evt.item;
                const dealId = card.dataset.dealId;
                const stage = evt.to.dataset.stage;
                const order = evt.newIndex;
                const url = '{{ url('deals') }}/' + dealId + '/stage';
                const formData = new FormData();
                formData.append('stage', stage);
                formData.append('order', order);
                formData.append('_token', csrf);
                showLoader();
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                }).then(function (res) {
                    hideLoader();
                    if (!res.ok) {
                        Swal.fire('Error', 'Could not update deal stage.', 'error');
                        window.location.reload();
                    }
                }).catch(function () {
                    hideLoader();
                    Swal.fire('Error', 'Could not update deal stage.', 'error');
                    window.location.reload();
                });
            }
        });
    });
});
</script>
@endif
@endpush
