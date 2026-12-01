@extends('layouts.app')

@section('title', '403 Forbidden')

@section('content')
<div class="container my-5 text-center">
    <div class="card border-0 shadow-sm p-5 mx-auto" style="max-width: 540px;">
        <h1 class="display-4 fw-bold text-danger">403</h1>
        <h4 class="fw-bold mb-2">Access Denied</h4>
        <p class="text-muted mb-4">You do not have permission to edit or delete this property listing.</p>
        <div>
            <a href="{{ route('properties.index') }}" class="btn btn-teal">Back to All Properties</a>
        </div>
    </div>
</div>
@endsection
