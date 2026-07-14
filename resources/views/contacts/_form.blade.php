@php
    $contact = $contact ?? null;
    $morphTypes = ['App\Models\Customer' => 'Customer', 'App\Models\Company' => 'Company'];
    $selectedType = old('contactable_type', $contact?->contactable_type ?? request('contactable_type', 'App\Models\Customer'));
    $selectedId = old('contactable_id', $contact?->contactable_id ?? request('contactable_id'));
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" value="{{ old('first_name', $contact?->first_name) }}" class="form-control @error('first_name') is-invalid @enderror" required>
        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name', $contact?->last_name) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="{{ old('email', $contact?->email) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $contact?->phone) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Department</label>
        <input type="text" name="department" value="{{ old('department', $contact?->department) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Designation</label>
        <input type="text" name="designation" value="{{ old('designation', $contact?->designation) }}" class="form-control">
    </div>
    <div class="col-md-6">
        <label class="form-label">Linked Type <span class="text-danger">*</span></label>
        <select name="contactable_type" id="contactable_type" class="form-select" required>
            @foreach($morphTypes as $type => $label)
                <option value="{{ $type }}" @selected($selectedType === $type)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Linked Record <span class="text-danger">*</span></label>
        <select name="contactable_id" id="contactable_id" class="form-select select2" required>
            <option value="">— Select —</option>
            @if($selectedType === 'App\Models\Company')
                @foreach(\App\Models\Company::orderBy('name')->get(['id','name']) as $item)
                    <option value="{{ $item->id }}" @selected($selectedId == $item->id)>{{ $item->name }}</option>
                @endforeach
            @else
                @foreach(\App\Models\Customer::orderBy('name')->get(['id','name']) as $item)
                    <option value="{{ $item->id }}" @selected($selectedId == $item->id)>{{ $item->name }}</option>
                @endforeach
            @endif
        </select>
    </div>
    <div class="col-12">
        <div class="form-check">
            <input type="hidden" name="is_primary" value="0">
            <input type="checkbox" name="is_primary" value="1" class="form-check-input" id="is_primary" @checked(old('is_primary', $contact?->is_primary))>
            <label class="form-check-label" for="is_primary">Primary contact</label>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="3" class="form-control">{{ old('notes', $contact?->notes) }}</textarea>
    </div>
</div>
