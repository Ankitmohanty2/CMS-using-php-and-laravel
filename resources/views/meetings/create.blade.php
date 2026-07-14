@extends('layouts.crm')

@section('title', 'Schedule Meeting')
@section('page-title', 'Schedule Meeting')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('meetings.index') }}">Meetings</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('meetings.store') }}" data-loading>@csrf
        @include('meetings._form')
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Schedule Meeting</button><a href="{{ route('meetings.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
