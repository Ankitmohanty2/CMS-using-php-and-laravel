@extends('layouts.crm')

@section('title', $title)
@section('page-title', $title)
@section('page-subtitle', count($data) . ' records')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Reports</a></li>
    <li class="breadcrumb-item active">{{ $title }}</li>
@endsection

@section('page-actions')
    <div class="btn-group btn-group-sm">
        <a href="{{ route('reports.export', [$type, 'pdf']) }}?{{ http_build_query($filters) }}" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
        <a href="{{ route('reports.export', [$type, 'excel']) }}?{{ http_build_query($filters) }}" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        <a href="{{ route('reports.export', [$type, 'csv']) }}?{{ http_build_query($filters) }}" class="btn btn-outline-primary"><i class="bi bi-filetype-csv me-1"></i>CSV</a>
    </div>
@endsection

@section('content')
@php $users = \App\Models\User::orderBy('name')->get(['id','name']); @endphp

<div class="card-soft p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        @if(in_array($type, ['customers','tasks']))
            <div class="col-md-2"><label class="form-label small">Status</label><input type="text" name="status" value="{{ $filters['status'] ?? '' }}" class="form-control form-control-sm"></div>
        @endif
        @if($type === 'leads')
            <div class="col-md-2"><label class="form-label small">Source</label><input type="text" name="source" value="{{ $filters['source'] ?? '' }}" class="form-control form-control-sm"></div>
        @endif
        @if(in_array($type, ['sales','leads','performance']))
            <div class="col-md-2"><label class="form-label small">Owner</label>
                <select name="owner_id" class="form-select form-select-sm"><option value="">All</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(($filters['owner_id'] ?? '')==$u->id)>{{ $u->name }}</option>@endforeach</select>
            </div>
        @endif
        @if($type === 'sales')
            <div class="col-md-2"><label class="form-label small">Stage</label>
                <select name="stage" class="form-select form-select-sm"><option value="">All</option>@foreach(['new','qualified','proposal','negotiation','won','lost'] as $s)<option value="{{ $s }}" @selected(($filters['stage'] ?? '')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
            </div>
        @endif
        @if($type === 'tasks')
            <div class="col-md-2"><label class="form-label small">Priority</label><input type="text" name="priority" value="{{ $filters['priority'] ?? '' }}" class="form-control form-control-sm"></div>
        @endif
        <div class="col-md-2"><label class="form-label small">From</label><input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><label class="form-label small">To</label><input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm">Apply</button></div>
    </form>
</div>

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead>
            <tr>
                @php $first = $data->first(); @endphp
                @if($first)
                    @foreach(array_keys($first->toArray()) as $col)
                        <th>{{ ucfirst(str_replace('_', ' ', $col)) }}</th>
                    @endforeach
                @else
                    <th>No data</th>
                @endif
            </tr>
            </thead>
            <tbody>
            @forelse($data as $row)
                <tr>
                    @foreach((array) $row->toArray() as $value)
                        <td>{{ is_array($value) ? json_encode($value) : ($value ?? '—') }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td class="text-center text-muted py-4">No data for selected filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
