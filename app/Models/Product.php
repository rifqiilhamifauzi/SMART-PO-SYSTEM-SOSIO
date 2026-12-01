<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'product_category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'is_unlimited_stock',
        'is_available',
        'is_preorder',
        'min_order',
        'max_order',
        'image',
        'po_lead_time',
        'po_delivery_date',
        'total_sold',
        'rating_avg',
    ];

    protected $castsExpected = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_unlimited_stock' => 'boolean',
        'is_available' => 'boolean',
        'is_preorder' => 'boolean',
        'min_order' => 'integer',
        'max_order' => 'integer',
        'po_delivery_date' => 'date',
        'total_sold' => 'integer',
        'rating_avg' => 'decimal:2',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_unlimited_stock' => 'boolean',
            'is_available' => 'boolean',
            'is_preorder' => 'boolean',
            'min_order' => 'integer',
            'max_order' => 'integer',
            'po_delivery_date' => 'date',
            'total_sold' => 'integer',
            'rating_avg' => 'decimal:2',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true)
            ->where(function ($q) {
                $q->where('is_unlimited_stock', true)
                    ->orWhere('stock', '>', 0);
            });
    }

    public function scopePreorder(Builder $query): Builder
    {
        return $query->where('is_preorder', true);
    }

    public function isSoldOut(): bool
    {
        if ($this->is_unlimited_stock) {
            return false;
        }
        return $this->stock <= 0;
    }
}

