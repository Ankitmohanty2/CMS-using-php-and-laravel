@extends('layouts.crm')

@section('title', 'Files')
@section('page-title', 'File Manager')
@section('page-subtitle', 'Upload and manage attachments')

@section('breadcrumb')
    <li class="breadcrumb-item active">Files</li>
@endsection

@section('content')
@php
    $morphTypes = ['App\Models\Customer'=>'Customer','App\Models\Company'=>'Company','App\Models\Lead'=>'Lead','App\Models\Deal'=>'Deal','App\Models\Task'=>'Task','App\Models\Note'=>'Note'];
    $isPaginated = $files instanceof \Illuminate\Pagination\AbstractPaginator;
@endphp

<div class="card-soft p-4 mb-3">
    <h5 class="mb-3">Upload File</h5>
    <form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data" data-loading>@csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-4"><label class="form-label">File <span class="text-danger">*</span></label><input type="file" name="file" class="form-control @error('file') is-invalid @enderror" required>@error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-3"><label class="form-label">Attach To Type</label>
                <select name="attachable_type" class="form-select" required>@foreach($morphTypes as $type=>$label)<option value="{{ $type }}" @selected(old('attachable_type', request('attachable_type'))===$type)>{{ $label }}</option>@endforeach</select>
            </div>
            <div class="col-md-3"><label class="form-label">Record ID</label><input type="number" name="attachable_id" value="{{ old('attachable_id', request('attachable_id')) }}" class="form-control" required></div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100"><i class="bi bi-upload me-1"></i>Upload</button></div>
        </div>
    </form>
</div>

@if($attachable)
    <div class="alert alert-info py-2">Showing files for {{ class_basename($attachable) }} #{{ $attachable->id }}</div>
@endif

<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Name</th><th>Type</th><th>Size</th><th>Uploaded By</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($isPaginated ? $files : $files as $file)
                <tr>
                    <td><i class="bi bi-file-earmark me-1 text-muted"></i>{{ $file->name ?? $file->file_name }}</td>
                    <td><span class="badge badge-soft">{{ $file->mime_type }}</span></td>
                    <td>{{ $file->size ? number_format($file->size / 1024, 1) . ' KB' : '—' }}</td>
                    <td>{{ $file->uploader?->name ?? '—' }}</td>
                    <td>{{ $file->created_at?->format('M d, Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('files.download', $file) }}" class="btn btn-outline-secondary btn-sm" title="Download"><i class="bi bi-download"></i></a>
                        @if($file->isImage() || $file->isPdf())
                            <a href="{{ route('files.preview', $file) }}" class="btn btn-outline-primary btn-sm" target="_blank" title="Preview"><i class="bi bi-eye"></i></a>
                        @endif
                        <form action="{{ route('files.destroy', $file) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No files found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($isPaginated && $files->hasPages())<div class="p-3 border-top">{{ $files->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
