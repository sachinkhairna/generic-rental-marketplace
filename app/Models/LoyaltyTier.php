<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoyaltyTier extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'min_bookings', 'max_bookings', 'discount_percentage', 'benefits', 'is_active'];
    protected $casts = ['is_active' => 'boolean', 'discount_percentage' => 'decimal:2'];

    public function users(): HasMany { return $this->hasMany(User::class); }
}