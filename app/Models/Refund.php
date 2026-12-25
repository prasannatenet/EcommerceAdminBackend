<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Hidden(['payout_destination'])]
class Refund extends Model
{
    protected $fillable = [
        'uuid', 'order_id', 'payment_transaction_id', 'requested_by', 'processed_by',
        'method', 'status', 'amount', 'currency', 'gateway_payment_id',
        'gateway_refund_id', 'receipt', 'payload', 'reason', 'coins_credited',
        'payout_provider_id', 'gateway_payout_id', 'gateway_transfer_id', 'payout_reference_id',
        'payout_contact_id', 'payout_fund_account_id',
        'payout_destination_type', 'payout_destination', 'payout_attempt', 'processed_at', 'credit_note_sent_at',
        'return_request_id',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payload' => 'array',
            'coins_credited' => 'integer',
            'payout_destination' => 'encrypted:array',
            'payout_attempt' => 'integer',
            'processed_at' => 'datetime',
            'credit_note_sent_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function returnRequest(): BelongsTo
    {
        return $this->belongsTo(ReturnRequest::class);
    }

    public function paymentTransaction(): BelongsTo
    {
        return $this->belongsTo(PaymentTransaction::class);
    }

    public function payoutProvider(): BelongsTo
    {
        return $this->belongsTo(PaymentProvider::class, 'payout_provider_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'requested_by');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'processed_by');
    }
}
