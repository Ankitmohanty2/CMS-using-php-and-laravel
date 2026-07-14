@php $template = $template ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Name <span class="text-danger">*</span></label><input type="text" name="name" value="{{ old('name', $template?->name) }}" class="form-control @error('name') is-invalid @enderror" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-6"><label class="form-label">Subject <span class="text-danger">*</span></label><input type="text" name="subject" value="{{ old('subject', $template?->subject) }}" class="form-control @error('subject') is-invalid @enderror" required>@error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-12"><label class="form-label">Body <span class="text-danger">*</span></label><textarea name="body" rows="12" class="form-control @error('body') is-invalid @enderror" required>{{ old('body', $template?->body) }}</textarea>@error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-12"><div class="form-check"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $template?->is_active ?? true))><label class="form-check-label" for="is_active">Active template</label></div></div>
</div>
