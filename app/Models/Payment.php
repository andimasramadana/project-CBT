<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['reservation_id', 'amount', 'method', 'status', 'reference', 'verified_at', 'gateway', 'gateway_transaction_id', 'gateway_order_id', 'snap_token', 'gateway_status', 'payment_type', 'expiry_date', 'paid_at', 'gateway_payload'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'verified_at' => 'datetime',
            'expiry_date' => 'datetime',
            'paid_at' => 'datetime',
            'gateway_payload' => 'array',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Pembayaran diproses otomatis oleh Midtrans (bukan verifikasi manual).
     */
    public function isGatewayManaged(): bool
    {
        return $this->gateway === 'midtrans';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
