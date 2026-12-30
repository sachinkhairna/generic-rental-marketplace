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
        'vendor_id', 'ad_package_id', 'payment_transaction_id', 'coupon_id', 'coupon_code',
        'title', 'type', 'target_category_id', 'target_product_id', 'start_date', 'end_date',
        'amount', 'discount_amount', 'gst_amount', 'total_amount', 'payment_status', 'status',
        'rejection_reason', 'image_url', 'views', 'clicks'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(AdvertisementPackage::class, 'ad_package_id');
    }

    public function paymentTransaction(): BelongsTo
    {
        return $this->belongsTo(PaymentTransaction::class, 'payment_transaction_id');
    }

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