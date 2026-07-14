@extends('layouts.crm')

@section('title', 'Settings')
@section('page-title', 'System Settings')
@section('page-subtitle', 'Company, mail, currency & theme')

@section('breadcrumb')
    <li class="breadcrumb-item active">Settings</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('settings.update') }}" data-loading>@csrf @method('PUT')
        @foreach($settings as $group => $groupSettings)
            <h5 class="mb-3 text-capitalize">{{ $group }} Settings</h5>
            <div class="row g-3 mb-4 pb-3 border-bottom">
                @foreach($groupSettings as $setting)
                    <div class="col-md-6">
                        <label class="form-label">{{ ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                        @if($setting->type === 'password')
                            <input type="password" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}" class="form-control" autocomplete="off">
                        @elseif($setting->key === 'theme')
                            <select name="settings[{{ $setting->key }}]" class="form-select">
                                @foreach(['light','dark'] as $theme)
                                    <option value="{{ $theme }}" @selected(old('settings.'.$setting->key, $setting->value)===$theme)>{{ ucfirst($theme) }}</option>
                                @endforeach
                            </select>
                        @elseif($setting->type === 'number')
                            <input type="number" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}" class="form-control">
                        @else
                            <input type="{{ $setting->type === 'email' ? 'email' : 'text' }}" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}" class="form-control">
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
        <button type="submit" class="btn btn-primary">Save Settings</button>
    </form>
</div>

<div class="card-soft p-3 mt-3">
    <h5 class="mb-2">Roles & Permissions</h5>
    <p class="small text-muted mb-2">Manage role-based access separately.</p>
    <a href="{{ route('roles.index') }}" class="btn btn-outline-primary btn-sm">Manage Roles</a>
</div>
@endsection
