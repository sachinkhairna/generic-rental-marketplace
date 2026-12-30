<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'latitude',
        'longitude',
        'status',
        'rejection_reason',
        'approved_at',
        'approved_by',
        'state_id',
        'city_id',
        'has_used_trial',
        'razorpay_customer_id',
        'bank_account_holder',
        'bank_name',
        'bank_account_number',
        'bank_ifsc_code',
        'bank_branch_name',
        'upi_id',
        'custom_commission_rate',
        'custom_commission_note',
        'custom_commission_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role' => UserRole::class,
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'approved_at' => 'datetime',
        'has_used_trial' => 'boolean',
        'custom_commission_rate' => 'decimal:2',
        'custom_commission_expires_at' => 'datetime',
    ];

    // Helper methods
    public function isVendor(): bool
    {
        return $this->role === UserRole::VENDOR || $this->hasRole('vendor');
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN || $this->hasRole('admin');
    }

    public function isCustomer(): bool
    {
        return $this->role === UserRole::CUSTOMER || $this->hasRole('customer');
    }

    // Relationships
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // 👇 हे update करा (vendor_id foreign key specify करा)
    public function products()
    {
        return $this->hasMany(Product::class, 'vendor_id');
    }

    // 👇 (Optional) Bookings relationship
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'vendor_id');
    }
    public function state()
{
    return $this->belongsTo(\App\Models\State::class);
}

public function city()
{
    return $this->belongsTo(\App\Models\City::class);
}

    public function subscriptions()
    {
        return $this->hasMany(VendorSubscription::class, 'vendor_id')->latest();
    }

    public function activeSubscription()
    {
        return $this->hasOne(VendorSubscription::class, 'vendor_id')
            ->whereIn('status', ['trialing', 'active'])
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->latestOfMany();
    }

    public function paymentTransactions()
    {
        return $this->hasMany(PaymentTransaction::class)->latest();
    }

    public function hasUsedTrial(): bool
    {
        return (bool) $this->has_used_trial
            || $this->subscriptions()->whereNotNull('trial_ends_at')->exists();
    }

    public function hasBankDetails(): bool
    {
        return !empty($this->bank_account_holder)
            && !empty($this->bank_name)
            && !empty($this->bank_account_number)
            && !empty($this->bank_ifsc_code);
    }

    public function getMaskedBankAccountAttribute(): ?string
    {
        $acc = trim((string) ($this->bank_account_number ?? ''));
        if ($acc === '') {
            return null;
        }

        if (strlen($acc) <= 4) {
            return $acc;
        }

        return str_repeat('X', max(4, strlen($acc) - 4)) . substr($acc, -4);
    }

    public function hasCustomCommissionOverride(): bool
    {
        if ($this->custom_commission_rate === null) {
            return false;
        }

        if ($this->custom_commission_expires_at && now()->gt($this->custom_commission_expires_at)) {
            return false;
        }

        return true;
    }
}
