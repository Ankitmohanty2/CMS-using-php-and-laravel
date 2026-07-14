@php $company = $company ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $company?->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $company?->email) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $company?->phone) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Website</label>
        <input type="text" name="website" value="{{ old('website', $company?->website) }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Industry</label>
        <input type="text" name="industry" value="{{ old('industry', $company?->industry) }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Employees</label>
        <input type="number" name="employees" value="{{ old('employees', $company?->employees) }}" class="form-control" min="0">
    </div>
    <div class="col-md-4">
        <label class="form-label">Revenue</label>
        <input type="number" step="0.01" name="revenue" value="{{ old('revenue', $company?->revenue) }}" class="form-control" min="0">
    </div>
    <div class="col-md-4">
        <label class="form-label">Country</label>
        <input type="text" name="country" value="{{ old('country', $company?->country) }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">City</label>
        <input type="text" name="city" value="{{ old('city', $company?->city) }}" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            @foreach(['active','inactive'] as $s)
                <option value="{{ $s }}" @selected(old('status', $company?->status ?? 'active') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Address</label>
        <textarea name="address" rows="2" class="form-control">{{ old('address', $company?->address) }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $company?->description) }}</textarea>
    </div>
</div>
