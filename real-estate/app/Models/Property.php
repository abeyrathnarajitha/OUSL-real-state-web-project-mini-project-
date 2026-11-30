<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Property extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Note: user_id is intentionally excluded so it cannot be changed via mass assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'property_image',
        'description',
        'location',
        'price',
        'contact_number',
    ];

    /**
     * Attribute type casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    /**
     * Each property belongs to one user (the publisher).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper to get the display URL for the property image.
     * Supports both uploaded storage images and bundled sample images.
     */
    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->property_image, 'images/')) {
            return asset($this->property_image);
        }

        if ($this->property_image && Storage::disk('public')->exists($this->property_image)) {
            return Storage::url($this->property_image);
        }

        return asset('images/samples/house-1.svg');
    }
}
