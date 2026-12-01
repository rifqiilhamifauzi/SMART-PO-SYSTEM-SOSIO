<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'google_id',
        'password',
        'phone',
        'avatar',
        'role',
        'is_active',
        'nim',
        'major',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'admin']);
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin();
    }

    public function isSellerStore(): bool
    {
        return $this->role === 'seller_store';
    }

    public function isSellerStudent(): bool
    {
        return $this->role === 'seller_student';
    }

    public function isSeller(): bool
    {
        return in_array($this->role, ['seller_store', 'seller_student', 'seller']) || $this->hasActiveStore();
    }

    public function isUser(): bool
    {
        return in_array($this->role, ['user', 'buyer']);
    }

    public function isActive(): bool
    {
        return $this->is_active !== false;
    }

    public function hasActiveStore(): bool
    {
        return $this->store()->where('status', 'active')->exists();
    }

    public function sellerApplications(): HasMany
    {
        return $this->hasMany(SellerApplication::class)->latest();
    }

    public function latestSellerApplication(): HasOne
    {
        return $this->hasOne(SellerApplication::class)->latestOfMany();
    }

    public function store(): HasOne
    {
        return $this->hasOne(Store::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class)->latest();
    }
}
