@php
    $user = $user ?? null;
    $edit = $edit ?? false;
    $roles = \Spatie\Permission\Models\Role::orderBy('name')->get(['id','name']);
    $selectedRoles = old('roles', isset($user) ? $user->roles->pluck('name')->all() : []);
@endphp
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Name <span class="text-danger">*</span></label><input type="text" name="name" value="{{ old('name', $user?->name) }}" class="form-control @error('name') is-invalid @enderror" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-6"><label class="form-label">Email <span class="text-danger">*</span></label><input type="email" name="email" value="{{ old('email', $user?->email) }}" class="form-control @error('email') is-invalid @enderror" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    @if(!$edit)
    <div class="col-md-6"><label class="form-label">Password <span class="text-danger">*</span></label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
    @endif
    <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $user?->phone) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Status</label>
        <select name="status" class="form-select">@foreach(['active','inactive'] as $s)<option value="{{ $s }}" @selected(old('status', $user?->status ?? 'active')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
    </div>
    <div class="col-md-6"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user?->date_of_birth?->format('Y-m-d')) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Avatar URL</label><input type="text" name="avatar" value="{{ old('avatar', $user?->avatar) }}" class="form-control"></div>
    <div class="col-12"><label class="form-label">Address</label><textarea name="address" rows="2" class="form-control">{{ old('address', $user?->address) }}</textarea></div>
    <div class="col-12"><label class="form-label">Roles</label>
        <div class="row">
            @foreach($roles as $role)
                <div class="col-md-4"><div class="form-check"><input type="checkbox" name="roles[]" value="{{ $role->name }}" class="form-check-input" id="role_{{ $role->id }}" @checked(in_array($role->name, $selectedRoles))><label class="form-check-label" for="role_{{ $role->id }}">{{ ucfirst($role->name) }}</label></div></div>
            @endforeach
        </div>
    </div>
    <div class="col-12"><div class="form-check"><input type="hidden" name="two_factor_enabled" value="0"><input type="checkbox" name="two_factor_enabled" value="1" class="form-check-input" id="two_factor" @checked(old('two_factor_enabled', $user?->two_factor_enabled))><label class="form-check-label" for="two_factor">Enable two-factor authentication</label></div></div>
</div>
