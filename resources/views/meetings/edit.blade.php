@extends('layouts.crm')

@section('title', 'Edit Meeting')
@section('page-title', 'Edit Meeting')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('meetings.index') }}">Meetings</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('meetings.update', $meeting) }}" data-loading>@csrf @method('PUT')
        @include('meetings._form', ['meeting' => $meeting])
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Update Meeting</button><a href="{{ route('meetings.show', $meeting) }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
