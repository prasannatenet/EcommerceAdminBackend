<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'phone', 'password', 'is_active', 'registration_source', 'last_login_at', 'gehna_coins', 'stripe_connect_account_id', 'email_verified_at', 'phone_verified_at', 'country', 'country_code', 'customer_role', 'profile_photo_path'])]
#[Hidden(['password', 'remember_token', 'stripe_connect_account_id'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $attributes = ['is_active' => true];

    public function hasCompleteCustomerProfile(): bool
    {
        $hasEmail = filled($this->email) && ! Str::endsWith($this->email, '@placeholder.invalid');
        $hasPhone = filled($this->phone) && filled($this->country_code);

        return filled($this->name)
            && ! ($this->registration_source === 'whatsapp' && $this->name === 'Customer')
            && $hasEmail
            && filled($this->country)
            && ($hasPhone || $this->email_verified_at !== null);
    }

    public static function normalizePhone(mixed $phone): mixed
    {
        if (! is_string($phone) || trim($phone) === '') {
            return is_string($phone) ? null : $phone;
        }

        return preg_replace('/[\s\-()]+/', '', $phone);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'gehna_coins' => 'integer',
            'password' => 'hashed',
        ];
    }

    public function customerEvents(): HasMany
    {
        return $this->hasMany(CustomerEvent::class);
    }

    public function cartSessions(): HasMany
    {
        return $this->hasMany(CartSession::class);
    }

    public function gehnaCoinTransactions(): HasMany
    {
        return $this->hasMany(GehnaCoinTransaction::class);
    }
}
