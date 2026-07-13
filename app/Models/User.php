<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'id_status' => 'integer',
            'add_status' => 'integer',
            'btc_fund' => 'decimal:8',
        ];
    }

    public function isIdentityVerified(): bool
    {
        return $this->id_status === 2;
    }

    public function isAddressVerified(): bool
    {
        return $this->add_status === 2;
    }

    public function isKycVerified(): bool
    {
        return $this->isIdentityVerified() && $this->isAddressVerified();
    }

    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class, 'user_id', 'user_id');
    }
}
