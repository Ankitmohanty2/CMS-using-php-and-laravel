@php
    $deal = $deal ?? null;
    $users = \App\Models\User::orderBy('name')->get(['id','name']);
    $customers = \App\Models\Customer::orderBy('name')->get(['id','name']);
    $companies = \App\Models\Company::orderBy('name')->get(['id','name']);
    $leads = \App\Models\Lead::orderBy('title')->get(['id','title']);
    $stages = ['new','qualified','proposal','negotiation','won','lost'];
@endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" value="{{ old('title', $deal?->title) }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Stage</label>
        <select name="stage" class="form-select">@foreach($stages as $s)<option value="{{ $s }}" @selected(old('stage', $deal?->stage ?? 'new')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Customer</label>
        <select name="customer_id" class="form-select select2"><option value="">—</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id', $deal?->customer_id)==$c->id)>{{ $c->name }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Company</label>
        <select name="company_id" class="form-select select2"><option value="">—</option>@foreach($companies as $c)<option value="{{ $c->id }}" @selected(old('company_id', $deal?->company_id)==$c->id)>{{ $c->name }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Lead</label>
        <select name="lead_id" class="form-select select2"><option value="">—</option>@foreach($leads as $l)<option value="{{ $l->id }}" @selected(old('lead_id', $deal?->lead_id)==$l->id)>{{ $l->title }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Owner</label>
        <select name="owner_id" class="form-select select2"><option value="">—</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(old('owner_id', $deal?->owner_id)==$u->id)>{{ $u->name }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Expected Revenue</label><input type="number" step="0.01" name="expected_revenue" value="{{ old('expected_revenue', $deal?->expected_revenue) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Probability (%)</label><input type="number" min="0" max="100" name="probability" value="{{ old('probability', $deal?->probability) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Closing Date</label><input type="date" name="closing_date" value="{{ old('closing_date', $deal?->closing_date?->format('Y-m-d')) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Pipeline Order</label><input type="number" min="0" name="pipeline_order" value="{{ old('pipeline_order', $deal?->pipeline_order) }}" class="form-control"></div>
    <div class="col-md-8"><label class="form-label">Lost Reason</label><input type="text" name="lost_reason" value="{{ old('lost_reason', $deal?->lost_reason) }}" class="form-control"></div>
    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control">{{ old('description', $deal?->description) }}</textarea></div>
</div>
