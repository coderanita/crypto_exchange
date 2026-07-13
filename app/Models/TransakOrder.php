<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransakOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'partner_order_id',
        'transak_order_id',
        'wallet_address',
        'fiat_amount',
        'fiat_currency',
        'crypto_amount',
        'crypto_currency',
        'network',
        'payment_method',
        'status',
        'event_id',
        'transaction_hash',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'fiat_amount' => 'decimal:2',
            'crypto_amount' => 'decimal:8',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
