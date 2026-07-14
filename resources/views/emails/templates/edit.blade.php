@extends('layouts.crm')

@section('title', 'Edit Template')
@section('page-title', 'Edit Email Template')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('emails.templates.index') }}">Templates</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('emails.templates.update', $template) }}" data-loading>@csrf @method('PUT')
        @include('emails.templates._form', ['template' => $template])
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Update Template</button><a href="{{ route('emails.templates.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
