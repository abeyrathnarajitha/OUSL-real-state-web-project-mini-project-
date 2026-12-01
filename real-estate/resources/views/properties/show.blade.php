@extends('layouts.app')

@section('title', $property->title)

@section('content')
<div class="container my-4">
    <div class="mb-3">
        <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to All Properties</a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="row g-0">
            <div class="col-lg-6 p-3">
                <img
                    src="{{ $property->image_url }}"
                    alt="{{ $property->title }}"
                    class="property-detail-img"
                >
            </div>
            <div class="col-lg-6 p-4 d-flex flex-column">
                <h2 class="fw-bold mb-2">{{ $property->title }}</h2>
                <p class="property-price fs-4 mb-3">Rs. {{ number_format($property->price, 2) }}</p>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item px-0">
                        <strong>Location / Address:</strong> {{ $property->location }}
                    </li>
                    <li class="list-group-item px-0">
                        <strong>Contact Number:</strong> {{ $property->contact_number }}
                    </li>
                    <li class="list-group-item px-0">
                        <strong>Published By:</strong> {{ $property->user->name }}
                    </li>
                    <li class="list-group-item px-0">
                        <strong>Listing Date:</strong> {{ $property->created_at->format('F j, Y') }}
                    </li>
                </ul>

                <h5 class="fw-bold">Property Description</h5>
                <p class="text-muted" style="white-space: pre-line;">{{ $property->description }}</p>

                @if (Auth::id() === $property->user_id)
                    <div class="mt-auto pt-3 border-top d-flex gap-2">
                        <a href="{{ route('properties.edit', $property) }}" class="btn btn-warning">Edit Listing</a>
                        <form
                            action="{{ route('properties.destroy', $property) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this property listing?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Listing</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
