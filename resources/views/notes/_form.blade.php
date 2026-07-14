@php
    $note = $note ?? null;
    $morphTypes = ['App\Models\Customer'=>'Customer','App\Models\Company'=>'Company','App\Models\Lead'=>'Lead','App\Models\Deal'=>'Deal'];
    $selectedType = old('notable_type', $note?->notable_type ?? request('notable_type', 'App\Models\Customer'));
    $selectedId = old('notable_id', $note?->notable_id ?? request('notable_id'));
@endphp
<div class="row g-3">
    <div class="col-md-8"><label class="form-label">Title</label><input type="text" name="title" value="{{ old('title', $note?->title) }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Linked Type <span class="text-danger">*</span></label>
        <select name="notable_type" class="form-select" required>@foreach($morphTypes as $type=>$label)<option value="{{ $type }}" @selected($selectedType===$type)>{{ $label }}</option>@endforeach</select>
    </div>
    <div class="col-md-4"><label class="form-label">Linked Record ID <span class="text-danger">*</span></label><input type="number" name="notable_id" value="{{ $selectedId }}" class="form-control @error('notable_id') is-invalid @enderror" required>@error('notable_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-12"><label class="form-label">Content <span class="text-danger">*</span></label><textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $note?->content) }}</textarea>@error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-12"><div class="form-check"><input type="hidden" name="is_private" value="0"><input type="checkbox" name="is_private" value="1" class="form-check-input" id="is_private" @checked(old('is_private', $note?->is_private))><label class="form-check-label" for="is_private">Private note (visible only to you)</label></div></div>
</div>
