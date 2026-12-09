<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CafeOrder extends Model
{
    protected $fillable = [
        'reservation_id',
        'user_id',
        'guest_name',
        'room_number',
        'total_amount',
        'payment_method',
        'payment_status',
        'status',
        'gateway',
        'gateway_transaction_id',
        'gateway_order_id',
        'snap_token',
        'gateway_status',
        'payment_type',
        'expiry_date',
        'paid_at',
        'gateway_payload',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'expiry_date' => 'datetime',
            'paid_at' => 'datetime',
            'gateway_payload' => 'array',
        ];
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function items(): HasMany
    {
        return $this->hasMany(CafeOrderItem::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
