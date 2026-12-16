<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
    use HasFactory;
    protected $fillable = ['referrer_id', 'referee_id', 'status', 'reward_amount', 'payout_status'];
    protected $casts = ['reward_amount' => 'decimal:2'];

    public function referrer(): BelongsTo { return $this->belongsTo(User::class, 'referrer_id'); }
    public function referee(): BelongsTo { return $this->belongsTo(User::class, 'referee_id'); }
}