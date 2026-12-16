<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Advertisement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vendor_id', 'title', 'type', 'target_category_id', 'target_product_id',
        'start_date', 'end_date', 'amount', 'status', 'image_url', 'views', 'clicks'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'target_category_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'target_product_id');
    }
}