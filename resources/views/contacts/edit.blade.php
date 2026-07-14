@extends('layouts.crm')

@section('title', 'Edit Contact')
@section('page-title', 'Edit Contact')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('contacts.index') }}">Contacts</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="card-soft p-4">
    <form method="POST" action="{{ route('contacts.update', $contact) }}" data-loading>
        @csrf @method('PUT')
        @include('contacts._form', ['contact' => $contact])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Update Contact</button>
            <a href="{{ route('contacts.show', $contact) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
