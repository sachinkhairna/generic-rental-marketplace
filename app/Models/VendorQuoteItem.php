<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorQuoteItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'quote_id', 'lead_item_id', 'item_description',
        'quantity', 'unit_price', 'total_price', 'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(VendorQuote::class, 'quote_id');
    }

    public function leadItem(): BelongsTo
    {
        return $this->belongsTo(LeadItem::class);
    }
}
