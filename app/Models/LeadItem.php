<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id', 'category_id', 'subcategory_id', 'item_name',
        'quantity', 'unit', 'specifications', 'estimated_price',
    ];

    protected $casts = [
        'estimated_price' => 'decimal:2',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }

    public function quoteItems(): HasMany
    {
        return $this->hasMany(VendorQuoteItem::class);
    }
}
