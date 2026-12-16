<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id', 'title', 'lead_type', 'event_type', 'event_date',
        'guest_count', 'location', 'pincode', 'budget_min', 'budget_max',
        'description', 'status', 'moderation_status', 'contact_name',
        'contact_phone', 'contact_email',
    ];

    protected $casts = [
        'event_date' => 'date',
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(LeadItem::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(VendorQuote::class);
    }

    public function approvedQuotes()
    {
        return $this->quotes()->where('status', 'accepted');
    }

    // Scope: Only active & approved leads
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where('moderation_status', 'approved');
    }

    // Scope: Open leads (still accepting quotes)
    public function scopeOpen($query)
    {
        return $query->where('status', 'active')
                     ->where('moderation_status', 'approved')
                     ->where(function($q) {
                         $q->whereNull('event_date')
                           ->orWhere('event_date', '>=', now()->subDays(1));
                     });
    }
}
