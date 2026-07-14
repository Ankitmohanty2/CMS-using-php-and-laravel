@extends('layouts.crm')

@section('title', 'Edit Company')
@section('page-title', 'Edit Company')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li>
    <li class="breadcrumb-item"><a href="{{ route('companies.show', $company) }}">{{ $company->name }}</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('companies.update', $company) }}" data-loading>
        @csrf @method('PUT')
        @include('companies._form', ['company' => $company])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Update Company</button>
            <a href="{{ route('companies.show', $company) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
