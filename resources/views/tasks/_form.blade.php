@php
    $task = $task ?? null;
    $users = \App\Models\User::orderBy('name')->get(['id','name']);
    $morphTypes = ['App\Models\Customer'=>'Customer','App\Models\Lead'=>'Lead','App\Models\Deal'=>'Deal','App\Models\Company'=>'Company'];
    $selectedType = old('taskable_type', $task?->taskable_type ?? request('taskable_type'));
    $selectedId = old('taskable_id', $task?->taskable_id ?? request('taskable_id'));
@endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" value="{{ old('title', $task?->title) }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4"><label class="form-label">Assigned To</label>
        <select name="assigned_to" class="form-select select2"><option value="">—</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(old('assigned_to', $task?->assigned_to)==$u->id)>{{ $u->name }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Status</label>
        <select name="status" class="form-select">@foreach(['pending','in_progress','completed','cancelled'] as $s)<option value="{{ $s }}" @selected(old('status', $task?->status ?? 'pending')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Priority</label>
        <select name="priority" class="form-select">@foreach(['low','medium','high','urgent'] as $p)<option value="{{ $p }}" @selected(old('priority', $task?->priority ?? 'medium')===$p)>{{ ucfirst($p) }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Deadline</label><input type="datetime-local" name="deadline" value="{{ old('deadline', $task?->deadline?->format('Y-m-d\TH:i')) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Reminder At</label><input type="datetime-local" name="reminder_at" value="{{ old('reminder_at', $task?->reminder_at?->format('Y-m-d\TH:i')) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Linked Type</label>
        <select name="taskable_type" class="form-select"><option value="">— None —</option>@foreach($morphTypes as $type=>$label)<option value="{{ $type }}" @selected($selectedType===$type)>{{ $label }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Linked Record ID</label><input type="number" name="taskable_id" value="{{ $selectedId }}" class="form-control" placeholder="Record ID"></div>
    <div class="col-md-4"><label class="form-label">Recurrence Pattern</label><input type="text" name="recurrence_pattern" value="{{ old('recurrence_pattern', $task?->recurrence_pattern) }}" class="form-control"></div>
    <div class="col-12"><div class="form-check"><input type="hidden" name="is_recurring" value="0"><input type="checkbox" name="is_recurring" value="1" class="form-check-input" id="is_recurring" @checked(old('is_recurring', $task?->is_recurring))><label class="form-check-label" for="is_recurring">Recurring task</label></div></div>
    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control">{{ old('description', $task?->description) }}</textarea></div>
</div>
