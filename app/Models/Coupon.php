<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'type',
        'applicable_to',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'max_discount_amount',
        'usage_limit',
        'usage_count',
        'per_user_limit',
        'first_order_only',
        'discount_funded_by',
        'start_date',
        'expiry_date',
        'status',
        'description',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'usage_limit' => 'integer',
        'usage_count' => 'integer',
        'per_user_limit' => 'integer',
        'first_order_only' => 'boolean',
        'start_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->whereDate('start_date', '<=', now()->toDateString())
            ->whereDate('expiry_date', '>=', now()->toDateString());
    }

    public function scopeForContext($query, string $context)
    {
        return $query->whereIn('applicable_to', ['all', $context]);
    }

    public function getFormattedDiscountAttribute(): string
    {
        if ($this->discount_type === 'percentage') {
            return rtrim(rtrim((string) $this->discount_value, '0'), '.') . '% off';
        } elseif ($this->discount_type === 'fixed_amount') {
            return '₹' . number_format((float) $this->discount_value) . ' off';
        }

        return 'Free Delivery';
    }

    public function getTargetLabelAttribute(): string
    {
        return match ($this->applicable_to) {
            'customer_booking' => 'Customer Bookings',
            'subscription_plan' => 'Vendor Subscriptions',
            'advertisement_package' => 'Advertisement Plans',
            default => 'All Checkouts',
        };
    }
}
