@extends('layouts.crm')

@section('title', 'Edit Lead')
@section('page-title', 'Edit Lead')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('leads.index') }}">Leads</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('leads.update', $lead) }}" data-loading>@csrf @method('PUT')
        @include('leads._form', ['lead' => $lead])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Update Lead</button>
            <a href="{{ route('leads.show', $lead) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
