@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1 class="display-5 fw-bold mb-3">My Property</h1>
        <p class="lead mb-4">Find Your Property. Make Your Move.</p>
        <p class="mx-auto mb-4" style="max-width: 640px; opacity: 0.9;">
            A simple and reliable Sri Lankan real estate listing platform where registered users can publish, browse, and manage houses, apartments, land, and commercial properties.
        </p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">
            @auth
                <a href="{{ route('properties.index') }}" class="btn btn-teal btn-lg px-4">Browse All Properties</a>
                <a href="{{ route('properties.create') }}" class="btn btn-outline-light btn-lg px-4">Add a Property</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-teal btn-lg px-4">Get Started</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">Login to View Listings</a>
            @endauth
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="container my-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Why Use My Property?</h2>
        <p class="text-muted">Currently hosting <strong>{{ $totalProperties }}</strong> active property {{ $totalProperties === 1 ? 'listing' : 'listings' }} across Sri Lanka.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-box">
                <h5 class="fw-bold mb-2">Publish Easily</h5>
                <p class="text-muted mb-0">
                    Create a free account and post your house, land, apartment, or commercial property with photos, price, and contact details in minutes.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <h5 class="fw-bold mb-2">Browse Verified Listings</h5>
                <p class="text-muted mb-0">
                    Explore up-to-date listings from Matara, Akuressa, Galle, Weligama, Colombo, Kandy, and other areas across Sri Lanka.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <h5 class="fw-bold mb-2">Manage Your Ads</h5>
                <p class="text-muted mb-0">
                    View all your own advertisements in one place under My Listings, update details or images anytime, and remove sold properties safely.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
