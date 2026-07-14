@extends('layouts.crm')

@section('title', 'Create Task')
@section('page-title', 'Create Task')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tasks</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('tasks.store') }}" data-loading>@csrf
        @include('tasks._form')
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Create Task</button><a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
