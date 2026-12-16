<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'category_id',
        'subcategory_id',
        'name',
        'slug',
        'description',
        'images',
        'video_url',
        'video_type',
        'rental_type',
        'price_per_unit',
        'security_deposit',
        'available_quantity',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
        'price_per_unit' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    // Vendor relationship
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    // Category relationship
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
public function subcategory(): BelongsTo
{
    return $this->belongsTo(Category::class, 'subcategory_id');
}
    // Bookings for this product
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Scope: Active products only
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope: Featured products
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Get first image or placeholder (FIXED)
    public function getFirstImageUrlAttribute()
    {
        $images = $this->getImageArray();

        if (!empty($images)) {
            return asset('storage/' . $images[0]);
        }

        return asset('images/placeholder.jpg');
    }

    // Get all images with full URLs (FIXED)
    public function getAllImagesAttribute()
    {
        $images = $this->getImageArray();

        return array_map(function($image) {
            return asset('storage/' . $image);
        }, $images);
    }

    // Check if has video
    public function getHasVideoAttribute()
    {
        return !empty($this->video_url);
    }

    // Get video embed URL
    public function getVideoEmbedUrlAttribute()
    {
        if (!$this->video_url) {
            return null;
        }

        if ($this->video_type === 'youtube') {
            preg_match('/[\?\&]v=([^\?\&]+)/', $this->video_url, $matches);
            return $matches ? 'https://www.youtube.com/embed/' . $matches[1] : null;
        }

        if ($this->video_type === 'vimeo') {
            preg_match('/\/(\d+)/', $this->video_url, $matches);
            return $matches ? 'https://player.vimeo.com/video/' . $matches[1] : null;
        }

        return asset('storage/' . $this->video_url);
    }

    // Helper method to safely get images as array
    protected function getImageArray()
    {
        $images = $this->images;

        // If images is null, return empty array
        if (is_null($images)) {
            return [];
        }

        // If images is already an array, return it
        if (is_array($images)) {
            return $images;
        }

        // If images is a string (JSON), decode it
        if (is_string($images)) {
            $decoded = json_decode($images, true);
            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    public function likedByUsers()
{
    return $this->belongsToMany(User::class, 'product_likes', 'product_id', 'customer_id')->withTimestamps();
}

// Accessor for likes count
public function getLikesCountAttribute()
{
    return $this->likedByUsers()->count();
}
}
