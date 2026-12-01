@extends('layouts.app')

@section('title', 'My Listings')

@section('content')
<div class="container my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">My Listings</h2>
            <p class="text-muted mb-0">Manage the property advertisements you have published.</p>
        </div>
        <a href="{{ route('properties.create') }}" class="btn btn-teal">+ Add New Property</a>
    </div>

    @if ($properties->isEmpty())
        <div class="card border-0 shadow-sm text-center p-5">
            <h4 class="fw-bold mb-2">You Have No Listings Yet</h4>
            <p class="text-muted mb-3">
                Start advertising your property today by clicking the button below.
            </p>
            <div>
                <a href="{{ route('properties.create') }}" class="btn btn-teal">Create Your First Listing</a>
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
                            <p class="text-muted small mb-3">
                                Listed on {{ $property->created_at->format('Y-m-d') }}
                            </p>

                            <div class="mt-auto d-flex gap-2">
                                <a href="{{ route('properties.show', $property) }}" class="btn btn-outline-primary btn-sm flex-fill">View</a>
                                <a href="{{ route('properties.edit', $property) }}" class="btn btn-outline-warning btn-sm flex-fill">Edit</a>
                                <form
                                    action="{{ route('properties.destroy', $property) }}"
                                    method="POST"
                                    class="flex-fill"
                                    onsubmit="return confirm('Are you sure you want to delete this property listing?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">Delete</button>
                                </form>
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
