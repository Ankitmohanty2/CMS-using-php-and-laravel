@extends('layouts.crm')

@section('title', 'Create Contact')
@section('page-title', 'Create Contact')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('contacts.index') }}">Contacts</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('contacts.store') }}" data-loading>
        @csrf
        @include('contacts._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Create Contact</button>
            <a href="{{ route('contacts.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
