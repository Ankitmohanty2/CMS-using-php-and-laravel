@php
    $lead = $lead ?? null;
    $users = \App\Models\User::orderBy('name')->get(['id','name']);
    $companies = \App\Models\Company::orderBy('name')->get(['id','name']);
    $customers = \App\Models\Customer::orderBy('name')->get(['id','name']);
    $sources = ['website','facebook','instagram','linkedin','referral','advertisement','walk_in','email','phone'];
    $statuses = ['new','contacted','qualified','proposal','negotiation','won','lost'];
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" value="{{ old('title', $lead?->title) }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact Name <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $lead?->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $lead?->email) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $lead?->phone) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Company Name</label><input type="text" name="company_name" value="{{ old('company_name', $lead?->company_name) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Linked Company</label>
        <select name="company_id" class="form-select select2"><option value="">—</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id', $lead?->company_id)==$c->id)>{{ $c->name }}</option>@endforeach</select>
    </div>
    <div class="col-md-6"><label class="form-label">Customer</label>
        <select name="customer_id" class="form-select select2"><option value="">—</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id', $lead?->customer_id)==$c->id)>{{ $c->name }}</option>@endforeach</select>
    </div>
    <div class="col-md-6"><label class="form-label">Owner</label>
        <select name="owner_id" class="form-select select2"><option value="">—</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(old('owner_id', $lead?->owner_id)==$u->id)>{{ $u->name }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Source</label>
        <select name="source" class="form-select">@foreach($sources as $s)<option value="{{ $s }}" @selected(old('source', $lead?->source)===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Status</label>
        <select name="status" class="form-select">@foreach($statuses as $s)<option value="{{ $s }}" @selected(old('status', $lead?->status ?? 'new')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Score (0-100)</label><input type="number" name="score" min="0" max="100" value="{{ old('score', $lead?->score) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Estimated Value</label><input type="number" step="0.01" name="estimated_value" value="{{ old('estimated_value', $lead?->estimated_value) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Follow-up Date</label><input type="date" name="follow_up_date" value="{{ old('follow_up_date', $lead?->follow_up_date?->format('Y-m-d')) }}" class="form-control"></div>
    <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" rows="3" class="form-control">{{ old('notes', $lead?->notes) }}</textarea></div>
</div>
