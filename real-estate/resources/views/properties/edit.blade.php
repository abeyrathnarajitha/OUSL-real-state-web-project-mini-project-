@extends('layouts.app')

@section('title', 'Edit Property')

@section('content')
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-1">Edit Property</h2>
                    <p class="text-muted mb-4">Update your property details below.</p>

                    <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Property Title</label>
                            <input
                                type="text"
                                name="title"
                                id="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $property->title) }}"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Location / Address</label>
                            <input
                                type="text"
                                name="location"
                                id="location"
                                class="form-control @error('location') is-invalid @enderror"
                                value="{{ old('location', $property->location) }}"
                                required
                            >
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Price (LKR)</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="price"
                                    id="price"
                                    class="form-control @error('price') is-invalid @enderror"
                                    value="{{ old('price', $property->price) }}"
                                    required
                                >
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="contact_number" class="form-label">Contact Number</label>
                                <input
                                    type="text"
                                    name="contact_number"
                                    id="contact_number"
                                    class="form-control @error('contact_number') is-invalid @enderror"
                                    value="{{ old('contact_number', $property->contact_number) }}"
                                    required
                                >
                                @error('contact_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Current Property Image</label>
                            <img
                                src="{{ $property->image_url }}"
                                alt="{{ $property->title }}"
                                class="rounded mb-2"
                                style="max-height: 160px; object-fit: cover;"
                            >
                            <label for="property_image" class="form-label d-block mt-2">Replace Image (Optional)</label>
                            <input
                                type="file"
                                name="property_image"
                                id="property_image"
                                class="form-control @error('property_image') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp"
                            >
                            <div class="form-text">Leave empty to keep the existing image. Max size: 2MB.</div>
                            @error('property_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">Property Description</label>
                            <textarea
                                name="description"
                                id="description"
                                rows="5"
                                class="form-control @error('description') is-invalid @enderror"
                                required
                            >{{ old('description', $property->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('properties.my-listings') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-teal px-4">Update Property</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
