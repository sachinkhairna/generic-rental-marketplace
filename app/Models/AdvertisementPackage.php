<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class AdvertisementPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'ad_type',
        'icon',
        'tagline',
        'description',
        'price',
        'duration_days',
        'max_concurrent_slots',
        'requires_admin_approval',
        'features',
        'is_active',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_days' => 'integer',
        'max_concurrent_slots' => 'integer',
        'requires_admin_approval' => 'boolean',
        'features' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $package) {
            if (empty($package->slug)) {
                $package->slug = Str::slug($package->name) . '-' . Str::random(4);
            }
        });
    }

    public function advertisements()
    {
        return $this->hasMany(Advertisement::class, 'ad_package_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'active');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('price');
    }

    public function getIsSuspendedAttribute(): bool
    {
        return $this->status === 'suspended' || !$this->is_active;
    }

    public function activeSlotsCount(): int
    {
        return $this->advertisements()
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->count();
    }

    public function hasAvailableSlot(): bool
    {
        if (is_null($this->max_concurrent_slots)) {
            return true;
        }

        return $this->activeSlotsCount() < $this->max_concurrent_slots;
    }
}
