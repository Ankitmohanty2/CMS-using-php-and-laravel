@extends('layouts.crm')

@section('title', 'Create Note')
@section('page-title', 'Create Note')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('notes.index') }}">Notes</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('notes.store') }}" data-loading>@csrf
        @include('notes._form')
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Create Note</button><a href="{{ route('notes.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
