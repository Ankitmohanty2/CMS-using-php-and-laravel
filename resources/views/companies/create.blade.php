@extends('layouts.crm')

@section('title', 'Create Company')
@section('page-title', 'Create Company')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('companies.index') }}">Companies</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('companies.store') }}" data-loading>
        @csrf
        @include('companies._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Create Company</button>
            <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
