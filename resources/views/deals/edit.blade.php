@extends('layouts.crm')

@section('title', 'Edit Deal')
@section('page-title', 'Edit Deal')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('deals.index') }}">Deals</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('deals.update', $deal) }}" data-loading>@csrf @method('PUT')
        @include('deals._form', ['deal' => $deal])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Update Deal</button>
            <a href="{{ route('deals.show', $deal) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
