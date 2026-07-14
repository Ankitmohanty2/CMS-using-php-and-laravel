@extends('layouts.crm')

@section('title', 'Compose Email')
@section('page-title', 'Compose Email')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('emails.index') }}">Emails</a></li>
    <li class="breadcrumb-item active">Compose</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('emails.send') }}" data-loading>@csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">To <span class="text-danger">*</span></label><input type="email" name="to" value="{{ old('to') }}" class="form-control @error('to') is-invalid @enderror" required>@error('to')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Template</label>
                <select name="email_template_id" id="email_template_id" class="form-select">
                    <option value="">— None —</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}" data-subject="{{ $template->subject }}" data-body="{{ e($template->body) }}" @selected(old('email_template_id')==$template->id)>{{ $template->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6"><label class="form-label">CC (comma separated)</label><input type="text" name="cc[]" value="{{ old('cc.0') }}" class="form-control" placeholder="cc@example.com"></div>
            <div class="col-md-6"><label class="form-label">BCC (comma separated)</label><input type="text" name="bcc[]" value="{{ old('bcc.0') }}" class="form-control"></div>
            <div class="col-12"><label class="form-label">Subject <span class="text-danger">*</span></label><input type="text" name="subject" id="email_subject" value="{{ old('subject') }}" class="form-control @error('subject') is-invalid @enderror" required>@error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-12"><label class="form-label">Body <span class="text-danger">*</span></label><textarea name="body" id="email_body" rows="10" class="form-control @error('body') is-invalid @enderror" required>{{ old('body') }}</textarea>@error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label">Link to Record Type</label>
                <select name="emailable_type" class="form-select"><option value="">—</option>@foreach(['App\Models\Customer'=>'Customer','App\Models\Lead'=>'Lead','App\Models\Deal'=>'Deal'] as $t=>$l)<option value="{{ $t }}" @selected(old('emailable_type')===$t)>{{ $l }}</option>@endforeach</select>
            </div>
            <div class="col-md-6"><label class="form-label">Record ID</label><input type="number" name="emailable_id" value="{{ old('emailable_id') }}" class="form-control"></div>
        </div>
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Send Email</button><a href="{{ route('emails.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('email_template_id')?.addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    if (opt.dataset.subject) document.getElementById('email_subject').value = opt.dataset.subject;
    if (opt.dataset.body) document.getElementById('email_body').value = opt.dataset.body;
});
</script>
@endpush
