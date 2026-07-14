@extends('layouts.crm')

@section('title', 'Reports')
@section('page-title', 'Reports')
@section('page-subtitle', 'Analytics and exports')

@section('breadcrumb')
    <li class="breadcrumb-item active">Reports</li>
@endsection

@section('content')
<div class="row g-3">
    @foreach($reportTypes as $key => $label)
        <div class="col-md-6 col-lg-4">
            <div class="card-soft p-3 h-100">
                <div class="d-flex align-items-start gap-3">
                    <span class="icon d-inline-flex align-items-center justify-content-center rounded-3" style="width:42px;height:42px;background:rgba(13,110,253,.12);color:#0d6efd"><i class="bi bi-bar-chart"></i></span>
                    <div class="flex-grow-1">
                        <h5 class="mb-1">{{ $label }}</h5>
                        <p class="small text-muted mb-2">View and export {{ strtolower($label) }} data.</p>
                        <a href="{{ route('reports.show', $key) }}" class="btn btn-primary btn-sm">Open Report</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
