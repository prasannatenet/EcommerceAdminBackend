<?php

namespace App\Models;

use Database\Factories\PaymentProviderFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Hidden([
    'secret_key',
    'webhook_secret',
    'payouts_active',
    'payout_environment',
    'payout_public_key',
    'payout_secret_key',
    'payout_webhook_secret',
    'payout_account_number',
])]
class PaymentProvider extends Model
{
    /** @use HasFactory<PaymentProviderFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'public_key', 'secret_key', 'webhook_secret', 'environment', 'is_active',
        'payouts_active', 'payout_environment', 'payout_public_key', 'payout_secret_key', 'payout_webhook_secret', 'payout_account_number',
    ];

    protected function casts(): array
    {
        return [
            'secret_key' => 'encrypted',
            'webhook_secret' => 'encrypted',
            'payout_secret_key' => 'encrypted',
            'payout_webhook_secret' => 'encrypted',
            'payout_account_number' => 'encrypted',
            'is_active' => 'boolean',
            'payouts_active' => 'boolean',
        ];
    }

    public function isReady(): bool
    {
        if (! $this->is_active || ! $this->isSupported()) {
            return false;
        }

        return match ($this->slug) {
            'cod' => true,
            'razorpay' => filled($this->public_key) && filled($this->secret_key),
            'cashfree' => filled($this->public_key) && filled($this->secret_key),
            'stripe' => filled($this->secret_key) && filled($this->webhook_secret),
        };
    }

    public function isSupported(): bool
    {
        return in_array($this->slug, ['cod', 'razorpay', 'stripe', 'cashfree'], true);
    }

    public function isPayoutSupported(): bool
    {
        return in_array($this->slug, ['razorpay', 'stripe', 'cashfree'], true);
    }

    public function isPayoutReady(): bool
    {
        if (! $this->payouts_active || ! $this->isPayoutSupported()) {
            return false;
        }

        return match ($this->slug) {
            'razorpay' => filled($this->payout_public_key) && filled($this->payout_secret_key)
                && filled($this->payout_webhook_secret) && filled($this->payout_account_number),
            'stripe' => filled($this->payout_secret_key) && filled($this->payout_webhook_secret),
            'cashfree' => filled($this->payout_public_key) && filled($this->payout_secret_key),
            default => false,
        };
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
