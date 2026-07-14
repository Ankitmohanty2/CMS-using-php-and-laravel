@extends('layouts.crm')

@section('title', 'Edit Task')
@section('page-title', 'Edit Task')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tasks</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('tasks.update', $task) }}" data-loading>@csrf @method('PUT')
        @include('tasks._form', ['task' => $task])
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Update Task</button><a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
