@extends('layouts.crm')

@section('title', $note->title ?? 'Note')
@section('page-title', $note->title ?? 'Note')
@section('page-subtitle', 'Created ' . ($note->created_at?->format('M d, Y') ?? ''))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('notes.index') }}">Notes</a></li>
    <li class="breadcrumb-item active">View</li>
@endsection

@section('page-actions')
    <a href="{{ route('notes.edit', $note) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline">@csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" data-confirm="Delete this record?"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="card-soft p-4">
    <div class="d-flex justify-content-between mb-3">
        <div>
            <div class="text-muted small">By {{ $note->user?->name ?? 'Unknown' }}</div>
            @if($note->is_private)<span class="badge text-bg-warning">Private</span>@endif
        </div>
        <div class="text-muted small">Linked: {{ class_basename($note->notable_type) }} @if($note->notable)#{{ $note->notable_id }} — {{ $note->notable->name ?? $note->notable->title ?? '' }}@endif</div>
    </div>
    <div class="note-content">{!! nl2br(e($note->content)) !!}</div>
</div>
@endsection
