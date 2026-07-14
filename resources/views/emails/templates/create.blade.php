@extends('layouts.crm')

@section('title', 'Create Template')
@section('page-title', 'Create Email Template')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('emails.templates.index') }}">Templates</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('emails.templates.store') }}" data-loading>@csrf
        @include('emails.templates._form')
        <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Create Template</button><a href="{{ route('emails.templates.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
    </form>
</div>
@endsection
