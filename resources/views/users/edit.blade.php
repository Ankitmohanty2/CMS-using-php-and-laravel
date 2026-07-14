@extends('layouts.crm')

@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('users.update', $user) }}" data-loading>@csrf @method('PUT')
        @include('users._form', ['user' => $user, 'edit' => true])
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Update User</button><a href="{{ route('users.show', $user) }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
