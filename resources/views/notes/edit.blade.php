@extends('layouts.crm')

@section('title', 'Edit Note')
@section('page-title', 'Edit Note')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('notes.index') }}">Notes</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('notes.update', $note) }}" data-loading>@csrf @method('PUT')
        @include('notes._form', ['note' => $note])
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Update Note</button><a href="{{ route('notes.show', $note) }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
