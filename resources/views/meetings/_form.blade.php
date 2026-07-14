@php
    $meeting = $meeting ?? null;
    $users = \App\Models\User::orderBy('name')->get(['id','name']);
    $morphTypes = ['App\Models\Customer'=>'Customer','App\Models\Lead'=>'Lead','App\Models\Deal'=>'Deal','App\Models\Company'=>'Company'];
    $selectedAttendees = old('attendee_ids', isset($meeting) ? $meeting->attendees->pluck('id')->all() : []);
@endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" value="{{ old('title', $meeting?->title) }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4"><label class="form-label">Status</label>
        <select name="status" class="form-select">@foreach(['scheduled','completed','cancelled'] as $s)<option value="{{ $s }}" @selected(old('status', $meeting?->status ?? 'scheduled')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
    </div>
    <div class="col-md-6"><label class="form-label">Starts At <span class="text-danger">*</span></label><input type="datetime-local" name="starts_at" value="{{ old('starts_at', $meeting?->starts_at?->format('Y-m-d\TH:i')) }}" class="form-control @error('starts_at') is-invalid @enderror" required>@error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-6"><label class="form-label">Ends At</label><input type="datetime-local" name="ends_at" value="{{ old('ends_at', $meeting?->ends_at?->format('Y-m-d\TH:i')) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Organizer</label>
        <select name="organizer_id" class="form-select select2"><option value="">—</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(old('organizer_id', $meeting?->organizer_id ?? auth()->id())==$u->id)>{{ $u->name }}</option>@endforeach</select>
    </div>
    <div class="col-md-6"><label class="form-label">Location</label><input type="text" name="location" value="{{ old('location', $meeting?->location) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Google Meet Link</label><input type="url" name="google_meet_link" value="{{ old('google_meet_link', $meeting?->google_meet_link) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Zoom Link</label><input type="url" name="zoom_link" value="{{ old('zoom_link', $meeting?->zoom_link) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Linked Type</label>
        <select name="meetingable_type" class="form-select"><option value="">—</option>@foreach($morphTypes as $type=>$label)<option value="{{ $type }}" @selected(old('meetingable_type', $meeting?->meetingable_type)===$type)>{{ $label }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Linked Record ID</label><input type="number" name="meetingable_id" value="{{ old('meetingable_id', $meeting?->meetingable_id) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Reminder At</label><input type="datetime-local" name="reminder_at" value="{{ old('reminder_at', $meeting?->reminder_at?->format('Y-m-d\TH:i')) }}" class="form-control"></div>
    <div class="col-12"><label class="form-label">Attendees</label>
        <select name="attendee_ids[]" class="form-select select2" multiple>
            @foreach($users as $u)<option value="{{ $u->id }}" @selected(in_array($u->id, $selectedAttendees))>{{ $u->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control">{{ old('description', $meeting?->description) }}</textarea></div>
</div>
