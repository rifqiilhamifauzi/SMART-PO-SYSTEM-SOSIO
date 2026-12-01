<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'application_id',
        'name',
        'slug',
        'type', // 'canteen', 'student'
        'campus_location_id',
        'store_category_id',
        'booth_number',
        'description',
        'logo',
        'banner',
        'phone',
        'whatsapp_number',
        'status', // 'pending', 'active', 'rejected', 'suspended'
        'is_open',
        'po_status', // 'open', 'closed'
        'po_start_time',
        'po_end_time',
        'po_batch_info',
        'estimated_prep_time',
        'rating_avg',
        'rating_count',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'po_start_time' => 'datetime',
            'po_end_time' => 'datetime',
            'rating_avg' => 'decimal:2',
            'rating_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campusLocation(): BelongsTo
    {
        return $this->belongsTo(CampusLocation::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(StoreCategory::class, 'store_category_id');
    }

    public function verification(): HasOne
    {
        return $this->hasOne(StoreVerification::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(SellerApplication::class, 'application_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeCanteen(Builder $query): Builder
    {
        return $query->where('type', 'canteen');
    }

    public function scopeStudent(Builder $query): Builder
    {
        return $query->where('type', 'student');
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_open', true);
    }

    public function isPoOpen(): bool
    {
        if ($this->po_status !== 'open') {
            return false;
        }

        if ($this->po_end_time && now()->isAfter($this->po_end_time)) {
            return false;
        }

        return true;
    }

    public function isCanteen(): bool
    {
        return $this->type === 'canteen';
    }

    public function isStudent(): bool
    {
        return $this->type === 'student';
    }

    public function recalculateRating(): void
    {
        $avg = $this->reviews()->avg('rating') ?? 0;
        $count = $this->reviews()->count();
        $this->update([
            'rating_avg' => round($avg, 2),
            'rating_count' => $count,
        ]);
    }
}

