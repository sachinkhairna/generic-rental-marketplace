<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_number',
        'customer_id',
        'vendor_id',
        'coupon_id',
        'coupon_code',
        'product_id',
        'rental_type',
        'order_type',
        'start_date',
        'end_date',
        'quantity',
        'price_per_unit',
        'subtotal',
        'security_deposit',
        'delivery_charge',
        'platform_fee',
        'commission_rate_applied',
        'commission_source',
        'platform_flat_fee',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'vendor_payout',
        'status',
        'payment_status',
        'payment_method',
        'transaction_id',
        'paid_at',
        'delivery_address',
        'delivery_latitude',
        'delivery_longitude',
        'scheduled_time',
        'delivery_notes',
        'vendor_notes',
        'rejection_reason',
        'rejection_message',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'paid_at' => 'datetime',
        'scheduled_time' => 'datetime',
        'price_per_unit' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'delivery_charge' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'commission_rate_applied' => 'decimal:2',
        'platform_flat_fee' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'vendor_payout' => 'decimal:2',
    ];

    // Relationships
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }
        public function scopeForVendor($query, $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }
}
