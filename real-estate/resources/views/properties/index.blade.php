@extends('layouts.app')

@section('title', 'All Properties')

@section('content')
<div class="container my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">All Properties</h2>
            <p class="text-muted mb-0">Browse the latest real estate listings published by our community.</p>
        </div>
        <a href="{{ route('properties.create') }}" class="btn btn-teal">+ Add New Property</a>
    </div>

    <!-- Search Bar -->
    <form action="{{ route('properties.index') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search by title or location (e.g. Matara, Galle, Colombo)..."
            >
            <button type="submit" class="btn btn-outline-secondary">Search</button>
            @if (request('search'))
                <a href="{{ route('properties.index') }}" class="btn btn-outline-danger">Clear</a>
            @endif
        </div>
    </form>

    @if ($properties->isEmpty())
        <div class="card border-0 shadow-sm text-center p-5">
            <h4 class="fw-bold mb-2">No Properties Found</h4>
            <p class="text-muted mb-3">
                There are no property listings to display right now. Be the first to publish a listing!
            </p>
            <div>
                <a href="{{ route('properties.create') }}" class="btn btn-teal">Publish a Property</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($properties as $property)
                <div class="col-md-6 col-lg-4">
                    <div class="card property-card h-100">
                        <img
                            src="{{ $property->image_url }}"
                            alt="{{ $property->title }}"
                            class="property-card-img"
                        >
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold mb-1">{{ $property->title }}</h5>
                            <p class="text-muted small mb-2">Location: {{ $property->location }}</p>
                            <p class="property-price mb-2">Rs. {{ number_format($property->price, 2) }}</p>
                            <p class="card-text text-muted small mb-3">
                                {{ \Illuminate\Support\Str::limit($property->description, 100) }}
                            </p>

                            <div class="mt-auto">
                                <div class="small text-muted mb-2">
                                    <div><strong>Contact:</strong> {{ $property->contact_number }}</div>
                                    <div><strong>Published by:</strong> {{ $property->user->name }}</div>
                                    <div><strong>Listed on:</strong> {{ $property->created_at->format('Y-m-d') }}</div>
                                </div>
                                <a href="{{ route('properties.show', $property) }}" class="btn btn-outline-primary btn-sm w-100">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $properties->links() }}
        </div>
    @endif
</div>
@endsection
