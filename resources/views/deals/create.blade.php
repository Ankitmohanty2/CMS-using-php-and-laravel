@extends('layouts.crm')

@section('title', 'Create Deal')
@section('page-title', 'Create Deal')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('deals.index') }}">Deals</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('deals.store') }}" data-loading>@csrf
        @include('deals._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Create Deal</button>
            <a href="{{ route('deals.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
