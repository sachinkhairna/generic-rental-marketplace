<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SubscriptionPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'description',
        'price',
        'billing_cycle',
        'duration_days',
        'trial_days',
        'commission_rate',
        'max_products',
        'max_leads_per_month',
        'max_featured_products',
        'features',
        'limitations',
        'badge_color',
        'razorpay_plan_id',
        'is_popular',
        'is_active',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'features' => 'array',
        'limitations' => 'array',
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
        'duration_days' => 'integer',
        'trial_days' => 'integer',
        'max_products' => 'integer',
        'max_leads_per_month' => 'integer',
        'max_featured_products' => 'integer',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $plan) {
            if (empty($plan->slug)) {
                $plan->slug = Str::slug($plan->name) . '-' . Str::random(4);
            }
        });
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(VendorSubscription::class, 'plan_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'active');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('price');
    }

    public function isTrialPlan(): bool
    {
        return $this->billing_cycle === 'trial' || ((float) $this->price === 0.0 && $this->duration_days <= 14);
    }

    public function isFreePlan(): bool
    {
        return (float) $this->price === 0.0 && $this->billing_cycle === 'lifetime';
    }

    public function getIsSuspendedAttribute(): bool
    {
        return $this->status === 'suspended' || !$this->is_active;
    }

    public function getPeriodLabelAttribute(): string
    {
        return match ($this->billing_cycle) {
            'trial' => $this->duration_days . ' Days Trial',
            'monthly' => 'month',
            'quarterly' => 'quarter',
            'yearly' => 'year',
            'lifetime' => 'forever',
            default => $this->duration_days . ' days',
        };
    }

    public function getSellerKeepPercentAttribute(): string
    {
        $keep = max(0, min(100, 100 - (float) $this->commission_rate));
        return rtrim(rtrim(number_format($keep, 2, '.', ''), '0'), '.');
    }
}
