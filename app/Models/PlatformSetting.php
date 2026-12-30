<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class PlatformSetting extends Model
{
    protected $fillable = [
        'default_buyer_fee_rate',
        'inactive_sub_commission_rate',
        'inactive_sub_flat_fee',
        'apply_seller_commission_at_checkout',
        'festival_offer_enabled',
        'festival_offer_name',
        'festival_commission_rate',
        'festival_starts_at',
        'festival_ends_at',
        'festival_override_custom_vendors',
        'emergency_override_enabled',
        'emergency_commission_rate',
        'emergency_reason',
        'emergency_activated_at',
        'updated_by',
    ];

    protected $casts = [
        'default_buyer_fee_rate' => 'decimal:2',
        'inactive_sub_commission_rate' => 'decimal:2',
        'inactive_sub_flat_fee' => 'decimal:2',
        'apply_seller_commission_at_checkout' => 'boolean',
        'festival_offer_enabled' => 'boolean',
        'festival_commission_rate' => 'decimal:2',
        'festival_starts_at' => 'datetime',
        'festival_ends_at' => 'datetime',
        'festival_override_custom_vendors' => 'boolean',
        'emergency_override_enabled' => 'boolean',
        'emergency_commission_rate' => 'decimal:2',
        'emergency_activated_at' => 'datetime',
    ];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Fetch the singleton platform settings row safely (creates default row if needed).
     */
    public static function current(): self
    {
        if (!Schema::hasTable('platform_settings')) {
            return new self([
                'default_buyer_fee_rate' => 5.00,
                'inactive_sub_commission_rate' => 15.00,
                'inactive_sub_flat_fee' => 0.00,
                'apply_seller_commission_at_checkout' => false,
                'festival_offer_enabled' => false,
                'emergency_override_enabled' => false,
            ]);
        }

        $existing = static::first();
        if ($existing) {
            return $existing;
        }

        return static::create([
            'default_buyer_fee_rate' => 5.00,
            'inactive_sub_commission_rate' => 15.00,
            'inactive_sub_flat_fee' => 0.00,
            'apply_seller_commission_at_checkout' => false,
        ]);
    }

    public function isFestivalOfferActiveNow(): bool
    {
        if (!$this->festival_offer_enabled || $this->festival_commission_rate === null) {
            return false;
        }

        $now = now();
        if ($this->festival_starts_at && $now->lt($this->festival_starts_at)) {
            return false;
        }
        if ($this->festival_ends_at && $now->gt($this->festival_ends_at)) {
            return false;
        }

        return true;
    }

    public function isEmergencyOverrideActiveNow(): bool
    {
        return (bool) $this->emergency_override_enabled && $this->emergency_commission_rate !== null;
    }
}
