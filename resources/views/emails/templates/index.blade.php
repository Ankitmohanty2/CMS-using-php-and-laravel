@extends('layouts.crm')

@section('title', 'Email Templates')
@section('page-title', 'Email Templates')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('emails.index') }}">Emails</a></li>
    <li class="breadcrumb-item active">Templates</li>
@endsection

@section('page-actions')
    <a href="{{ route('emails.templates.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Template</a>
@endsection

@section('content')
<div class="card-soft">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Name</th><th>Subject</th><th>Active</th><th>Created By</th><th>Updated</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($templates as $template)
                <tr>
                    <td class="fw-semibold">{{ $template->name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($template->subject, 50) }}</td>
                    <td>@if($template->is_active)<span class="badge text-bg-success">Active</span>@else<span class="badge text-bg-secondary">Inactive</span>@endif</td>
                    <td>{{ $template->creator?->name ?? '—' }}</td>
                    <td>{{ $template->updated_at?->diffForHumans() }}</td>
                    <td class="text-end">
                        <a href="{{ route('emails.templates.edit', $template) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('emails.templates.destroy', $template) }}" method="POST" class="d-inline">@csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No templates found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($templates->hasPages())<div class="p-3 border-top">{{ $templates->withQueryString()->links('pagination::bootstrap-5') }}</div>@endif
</div>
@endsection
