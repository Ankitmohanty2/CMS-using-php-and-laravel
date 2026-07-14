@extends('layouts.crm')

@section('title', 'Create User')
@section('page-title', 'Create User')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('users.store') }}" data-loading>@csrf
        @include('users._form')
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Create User</button><a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
