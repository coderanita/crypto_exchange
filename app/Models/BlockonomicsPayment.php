<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockonomicsPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'txid',
        'address',
        'user_id',
        'value_satoshi',
        'status',
        'credited_at',
    ];

    protected function casts(): array
    {
        return [
            'value_satoshi' => 'integer',
            'status' => 'integer',
            'credited_at' => 'datetime',
        ];
    }
}
