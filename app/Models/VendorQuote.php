<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorQuote extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id', 'vendor_id', 'total_amount', 'proposal',
        'includes', 'valid_until', 'status', 'match_score',
    ];

    protected $casts = [
        'includes' => 'array',
        'total_amount' => 'decimal:2',
        'valid_until' => 'date',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(VendorQuoteItem::class, 'quote_id');
    }

    // Check if quote is still valid
    public function getIsValidAttribute(): bool
    {
        if ($this->status !== 'pending') return false;
        if (!$this->valid_until) return true;
        return $this->valid_until->isFuture();
    }
}
