<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'store_id',
        'status',
        'fulfillment_type',
        'pickup_location',
        'delivery_address',
        'total_amount',
        'buyer_notes',
        'seller_notes',
        'rejection_reason',
        'estimated_ready_at',
        'pickup_time',
        'completed_at',
        'cancelled_at',
    ];

    protected $appends = [
        'status_label',
        'status_color',
        'estimated_ready_formatted',
        'estimated_ready_input',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'estimated_ready_at' => 'datetime',
            'pickup_time' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'PO-' . date('Ymd') . '-';
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        return $prefix . $random;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }

    public function review(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'processing' => 'Sedang Diproses',
            'ready_for_pickup' => 'Siap Diambil',
            'shipped' => 'Dalam Pengiriman',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'amber',
            'confirmed' => 'blue',
            'processing' => 'indigo',
            'ready_for_pickup' => 'emerald',
            'shipped' => 'cyan',
            'completed' => 'green',
            'rejected' => 'rose',
            'cancelled' => 'slate',
            default => 'gray',
        };
    }

    public function getEstimatedReadyFormattedAttribute(): ?string
    {
        if (!$this->estimated_ready_at) {
            return null;
        }

        return $this->estimated_ready_at->timezone('Asia/Jakarta')->format('H.i') . ' WIB';
    }

    public function getEstimatedReadyInputAttribute(): ?string
    {
        if (!$this->estimated_ready_at) {
            return null;
        }

        return $this->estimated_ready_at->timezone('Asia/Jakarta')->format('Y-m-d\TH:i');
    }
}

