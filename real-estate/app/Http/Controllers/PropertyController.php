<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    /**
     * Display all properties published by all registered users.
     */
    public function index(Request $request): View
    {
        $query = Property::with('user')->latest();

        // Simple search by title or location
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $properties = $query->paginate(9)->withQueryString();

        return view('properties.index', compact('properties'));
    }

    /**
     * Display only properties belonging to the logged-in user.
     */
    public function myListings(Request $request): View
    {
        $properties = $request->user()
            ->properties()
            ->latest()
            ->paginate(9);

        return view('properties.my-listings', compact('properties'));
    }

    /**
     * Show the form for creating a new property listing.
     */
    public function create(): View
    {
        return view('properties.create');
    }

    /**
     * Store a newly created property listing in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'property_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string', 'min:10'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'contact_number' => ['required', 'string', 'max:20'],
        ]);

        // Store uploaded image in storage/app/public/properties
        $imagePath = $request->file('property_image')->store('properties', 'public');

        // Associate automatically with the currently authenticated user
        $request->user()->properties()->create([
            'title' => $validated['title'],
            'property_image' => $imagePath,
            'description' => $validated['description'],
            'location' => $validated['location'],
            'price' => $validated['price'],
            'contact_number' => $validated['contact_number'],
        ]);

        return redirect()
            ->route('properties.my-listings')
            ->with('success', 'Property listing published successfully!');
    }

    /**
     * Display the specified property details.
     */
    public function show(Property $property): View
    {
        $property->load('user');

        return view('properties.show', compact('property'));
    }

    /**
     * Show the form for editing an owned property.
     */
    public function edit(Property $property): View
    {
        $this->authorize('update', $property);

        return view('properties.edit', compact('property'));
    }

    /**
     * Update an owned property in the database.
     */
    public function update(Request $request, Property $property): RedirectResponse
    {
        $this->authorize('update', $property);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'property_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string', 'min:10'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'contact_number' => ['required', 'string', 'max:20'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'price' => $validated['price'],
            'contact_number' => $validated['contact_number'],
        ];

        // Replace image only if a new file was uploaded
        if ($request->hasFile('property_image')) {
            if ($property->property_image && !str_starts_with($property->property_image, 'images/')) {
                Storage::disk('public')->delete($property->property_image);
            }

            $data['property_image'] = $request->file('property_image')->store('properties', 'public');
        }

        $property->update($data);

        return redirect()
            ->route('properties.my-listings')
            ->with('success', 'Property listing updated successfully!');
    }

    /**
     * Delete an owned property from the database.
     */
    public function destroy(Property $property): RedirectResponse
    {
        $this->authorize('delete', $property);

        // Delete uploaded image safely if it exists in public storage
        if ($property->property_image && !str_starts_with($property->property_image, 'images/')) {
            if (Storage::disk('public')->exists($property->property_image)) {
                Storage::disk('public')->delete($property->property_image);
            }
        }

        $property->delete();

        return redirect()
            ->route('properties.my-listings')
            ->with('success', 'Property listing deleted successfully.');
    }
}
