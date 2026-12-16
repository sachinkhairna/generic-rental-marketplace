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
}
