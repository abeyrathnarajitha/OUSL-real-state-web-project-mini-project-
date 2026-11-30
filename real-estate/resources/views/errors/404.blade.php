@extends('layouts.app')

@section('title', '404 Not Found')

@section('content')
<div class="container my-5 text-center">
    <div class="card border-0 shadow-sm p-5 mx-auto" style="max-width: 540px;">
        <h1 class="display-4 fw-bold text-secondary">404</h1>
        <h4 class="fw-bold mb-2">Page or Property Not Found</h4>
        <p class="text-muted mb-4">The property listing or page you are looking for does not exist or may have been removed.</p>
        <div>
            <a href="{{ route('home') }}" class="btn btn-teal">Return to Home</a>
        </div>
    </div>
</div>
@endsection
