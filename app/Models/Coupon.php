<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'type', 'discount_type', 'discount_value',
        'min_order_amount', 'max_discount_amount', 'usage_limit', 'usage_count',
        'start_date', 'expiry_date', 'status', 'description'
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'start_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function getFormattedDiscountAttribute()
    {
        if ($this->discount_type === 'percentage') {
            return $this->discount_value . '% off';
        } elseif ($this->discount_type === 'fixed_amount') {
            return '₹' . number_format($this->discount_value) . ' off';
        }
        return 'Free Delivery';
    }
}