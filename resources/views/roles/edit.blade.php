@extends('layouts.crm')

@section('title', 'Edit Role')
@section('page-title', 'Edit Role: ' . ucfirst($role->name))
@section('page-subtitle', 'Assign permissions by module')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">Roles</a></li>
    <li class="breadcrumb-item active">{{ ucfirst($role->name) }}</li>
@endsection

@section('content')
@php $assigned = old('permissions', $role->permissions->pluck('name')->all()); @endphp

<div class="card-soft p-4">
    <form method="POST" action="{{ route('roles.update', $role) }}" data-loading>@csrf @method('PUT')
        @foreach($permissions as $module => $modulePermissions)
            <div class="mb-4">
                <h6 class="text-uppercase text-muted small mb-2">{{ ucfirst($module) }}</h6>
                <div class="row">
                    @foreach($modulePermissions as $permission)
                        <div class="col-md-4 col-lg-3 mb-2">
                            <div class="form-check">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" class="form-check-input" id="perm_{{ $permission->id }}" @checked(in_array($permission->name, $assigned))>
                                <label class="form-check-label small" for="perm_{{ $permission->id }}">{{ str_replace($module.'.', '', $permission->name) }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Permissions</button>
            <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
