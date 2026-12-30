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
        'listing_type',
        'price_per_unit',
        'original_price',
        'sale_price',
        'security_deposit',
        'available_quantity',
        'is_featured',
        'combo_tag',
        'is_property',
        'property_type',
        'bhk',
        'area_sqft',
        'furnishing',
        'property_city',
        'property_locality',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
        'price_per_unit' => 'decimal:2',
        'original_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_property' => 'boolean',
        'area_sqft' => 'integer',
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
        return $query->where('products.status', 'active');
    }

    // Scope: Admin-approved products belonging to active sellers without suspended subscriptions
    public function scopeVisibleOnWeb($query)
    {
        return $query->where('products.status', 'active')
            ->whereHas('vendor', function ($v) {
                $v->where('status', 'active')
                    ->whereDoesntHave('subscriptions', fn ($sub) => $sub->where('status', 'suspended'));
            });
    }

    // Scope: Filter by Rent vs Buy mode
    public function scopeForListingMode($query, ?string $mode)
    {
        if ($mode === 'buy') {
            return $query->whereIn('products.listing_type', ['buy', 'both']);
        }
        if ($mode === 'rent') {
            return $query->whereIn('products.listing_type', ['rent', 'both']);
        }

        return $query;
    }

    // Effective Buy Price accessor
    public function getEffectiveSalePriceAttribute(): float
    {
        $sale = (float) ($this->sale_price ?? 0);
        return $sale > 0 ? $sale : (float) $this->price_per_unit;
    }

    // Original price comparison & percentage OFF accessors
    public function getDiscountPercentageAttribute(): int
    {
        $original = (float) ($this->original_price ?? 0);
        $current = (float) $this->price_per_unit;

        if ($original > $current && $current > 0) {
            return (int) round((($original - $current) / $original) * 100);
        }

        return 0;
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->discount_percentage > 0;
    }

    // Scope: Featured products
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Scope: Property rentals only
    public function scopeProperty($query)
    {
        return $query->where(function ($q) {
            $q->where('is_property', true)
                ->orWhereHas('category', fn ($cat) => $cat->where('slug', 'property-rent'));
        });
    }

    /**
     * Calculate distance (km) from customer GPS coordinates using the free MySQL Haversine formula,
     * filter optionally by max radius (km), and put nearest sellers on top.
     */
    public function scopeWithHaversineDistance(
        $query,
        float $latitude,
        float $longitude,
        ?float $radiusKm = null,
        bool $sortNearestFirst = true
    ) {
        if (empty($query->getQuery()->columns)) {
            $query->select('products.*');
        }

        $query->leftJoin('users as nearby_vendors', 'nearby_vendors.id', '=', 'products.vendor_id');

        $haversineExpr = '6371 * ACOS(LEAST(1, GREATEST(-1, '
            . 'COS(RADIANS(?)) * COS(RADIANS(nearby_vendors.latitude)) '
            . '* COS(RADIANS(nearby_vendors.longitude) - RADIANS(?)) '
            . '+ SIN(RADIANS(?)) * SIN(RADIANS(nearby_vendors.latitude))'
            . ')))';

        $query->selectRaw(
            "CASE WHEN nearby_vendors.latitude IS NULL OR nearby_vendors.longitude IS NULL THEN NULL ELSE ROUND({$haversineExpr}, 2) END as distance_km",
            [$latitude, $longitude, $latitude]
        );

        if ($radiusKm !== null && $radiusKm > 0) {
            $query->whereNotNull('nearby_vendors.latitude')
                ->whereNotNull('nearby_vendors.longitude')
                ->whereRaw(
                    "({$haversineExpr}) <= ?",
                    [$latitude, $longitude, $latitude, $radiusKm]
                );
        }

        if ($sortNearestFirst) {
            $query->orderByRaw('CASE WHEN nearby_vendors.latitude IS NULL OR nearby_vendors.longitude IS NULL THEN 1 ELSE 0 END ASC')
                ->orderBy('distance_km', 'asc');
        }

        return $query;
    }

    public function getDistanceLabelAttribute(): ?string
    {
        if (!array_key_exists('distance_km', $this->attributes) || $this->attributes['distance_km'] === null) {
            return null;
        }

        $km = (float) $this->attributes['distance_km'];
        if ($km < 1) {
            $meters = max(50, (int) round($km * 1000));
            return "{$meters} m away";
        }

        return number_format($km, 1) . ' km away';
    }

    // Helper to resolve stored relative path vs curated external URL
    protected function resolveImageUrl(string $image): string
    {
        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        return asset('media/' . ltrim($image, '/'));
    }

    // Get first image or placeholder (FIXED)
    public function getFirstImageUrlAttribute()
    {
        $images = $this->getImageArray();

        if (!empty($images)) {
            return $this->resolveImageUrl((string) $images[0]);
        }

        return 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=600&h=400&fit=crop';
    }

    // Get all images with full URLs (FIXED)
    public function getAllImagesAttribute()
    {
        $images = $this->getImageArray();

        return array_map(function ($image) {
            return $this->resolveImageUrl((string) $image);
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

        return asset('media/' . ltrim($this->video_url, '/'));
    }

    // Helper method to safely get images as array (handles single & legacy double-encoded JSON)
    public function getImageArray(): array
    {
        $images = $this->images;
        $attempts = 0;

        while (is_string($images) && $attempts < 3) {
            $decoded = json_decode($images, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                break;
            }
            $images = $decoded;
            $attempts++;
        }

        return is_array($images) ? array_values(array_filter($images, 'is_string')) : [];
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
