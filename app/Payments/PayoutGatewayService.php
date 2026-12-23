<?php

namespace App\Payments;

use App\Models\PaymentProvider;
use App\Models\Refund;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PayoutGatewayService
{
    public function createRazorpayContact(Refund $refund): string
    {
        $provider = $this->provider($refund, 'razorpay');
        $destination = $refund->payout_destination;

        $contactPayload = [
            'name' => $destination['beneficiary_name'],
            'type' => 'customer',
            'reference_id' => $refund->payout_reference_id,
            'notes' => ['refund_uuid' => $refund->uuid],
        ];
        if (filled($refund->order?->user?->email)) {
            $contactPayload['email'] = $refund->order->user->email;
        }
        if (filled($refund->order?->user?->phone)) {
            $contactPayload['contact'] = $refund->order->user->phone;
        }

        $contact = $this->razorpayRequest($provider)
            ->post('contacts', $contactPayload)
            ->throw()
            ->json();
        $contactId = $contact['id'] ?? null;
        if (! is_string($contactId) || $contactId === '') {
            throw new RuntimeException('RazorpayX did not return a contact ID.');
        }

        return $contactId;
    }

    public function createRazorpayFundAccount(Refund $refund, string $contactId): string
    {
        $provider = $this->provider($refund, 'razorpay');
        $destination = $refund->payout_destination;
        $fundAccountPayload = [
            'contact_id' => $contactId,
            'account_type' => $destination['type'] === 'vpa' ? 'vpa' : 'bank_account',
            $destination['type'] === 'vpa' ? 'vpa' : 'bank_account' => $destination['type'] === 'vpa'
                ? ['address' => $destination['vpa']]
                : [
                    'name' => $destination['beneficiary_name'],
                    'ifsc' => $destination['ifsc'],
                    'account_number' => $destination['account_number'],
                ],
        ];
        $fundAccount = $this->razorpayRequest($provider)
            ->post('fund_accounts', $fundAccountPayload)
            ->throw()
            ->json();
        $fundAccountId = $fundAccount['id'] ?? null;
        if (! is_string($fundAccountId) || $fundAccountId === '') {
            throw new RuntimeException('RazorpayX did not return a fund account ID.');
        }

        return $fundAccountId;
    }

    public function createRazorpayPayout(Refund $refund, string $fundAccountId): array
    {
        $provider = $this->provider($refund, 'razorpay');
        $destination = $refund->payout_destination;
        $payout = $this->razorpayRequest($provider)->withHeaders([
            'X-Payout-Idempotency' => $refund->payout_reference_id,
        ])
            ->post('payouts', [
                'account_number' => $provider->payout_account_number,
                'fund_account_id' => $fundAccountId,
                'amount' => $this->amountPaise($refund),
                'currency' => 'INR',
                'mode' => $destination['type'] === 'vpa' ? 'UPI' : 'IMPS',
                'purpose' => 'refund',
                'queue_if_low_balance' => true,
                'reference_id' => $refund->payout_reference_id,
                'narration' => 'Order refund',
                'notes' => ['refund_uuid' => $refund->uuid],
            ])
            ->throw();

        return $this->safeRazorpayResponse($payout->json());
    }

    public function createStripeTransfer(Refund $refund): array
    {
        $provider = $this->provider($refund, 'stripe');
        $accountId = $this->stripeAccountId($refund);
        $account = $this->stripeRequest($provider)->get("accounts/{$accountId}")->throw()->json();
        if (! ($account['payouts_enabled'] ?? false)) {
            throw new RuntimeException('The Stripe connected account is not enabled to receive payouts.');
        }

        $response = $this->stripeRequest($provider)->asForm()->withHeaders([
            'Idempotency-Key' => $this->stripeIdempotencyKey($refund, 'transfer'),
        ])->post('transfers', [
            'amount' => $this->amountPaise($refund),
            'currency' => 'inr',
            'destination' => $accountId,
            'transfer_group' => 'REFUND_'.$refund->uuid,
            'metadata' => ['refund_uuid' => $refund->uuid],
        ])->throw();

        return $this->safeStripeResponse($response->json());
    }

    public function createStripePayout(Refund $refund): array
    {
        $provider = $this->provider($refund, 'stripe');
        $accountId = $this->stripeAccountId($refund);

        $response = $this->stripeRequest($provider)->asForm()->withHeaders([
            'Stripe-Account' => $accountId,
            'Idempotency-Key' => $this->stripeIdempotencyKey($refund, 'payout'),
        ])->post('payouts', [
            'amount' => $this->amountPaise($refund),
            'currency' => 'inr',
            'description' => 'Order refund '.$refund->order_id,
            'metadata' => ['refund_uuid' => $refund->uuid],
        ])->throw();

        return $this->safeStripeResponse($response->json());
    }

    public function createCashfreePayout(Refund $refund): array
    {
        $provider = $this->provider($refund, 'cashfree');
        $request = $this->cashfreeRequest($provider);
        $lookup = $request->get('transfers', ['transfer_id' => $refund->payout_reference_id]);

        if ($lookup->successful()) {
            return $this->safeCashfreeResponse($lookup->json());
        }
        if (! $lookup->notFound()) {
            $lookup->throw();
        }

        $destination = $refund->payout_destination;
        $payload = [
            'transfer_id' => $refund->payout_reference_id,
            'transfer_amount' => round($this->amountPaise($refund) / 100, 2),
            'transfer_mode' => $destination['type'] === 'vpa' ? 'upi' : 'banktransfer',
            'beneficiary_details' => $destination['type'] === 'vpa'
                ? [
                    'beneficiary_name' => $destination['beneficiary_name'],
                    'beneficiary_instrument_details' => ['vpa' => $destination['vpa']],
                ]
                : [
                    'beneficiary_name' => $destination['beneficiary_name'],
                    'beneficiary_instrument_details' => [
                        'bank_account_number' => $destination['account_number'],
                        'bank_ifsc' => $destination['ifsc'],
                    ],
                ],
            'transfer_remarks' => 'Order refund',
        ];

        return $this->safeCashfreeResponse($request->post('transfers', $payload)->throw()->json());
    }

    private function provider(Refund $refund, string $slug): PaymentProvider
    {
        $provider = $refund->payoutProvider;
        if (! $provider || $provider->slug !== $slug || ! $provider->isPayoutReady()) {
            throw new RuntimeException('The selected payout provider is not configured and enabled.');
        }

        return $provider;
    }

    private function stripeAccountId(Refund $refund): string
    {
        $accountId = $refund->payout_destination['stripe_connect_account_id'] ?? null;
        if (! is_string($accountId) || ! preg_match('/^acct_[A-Za-z0-9]+$/', $accountId)) {
            throw new RuntimeException('The customer does not have a valid Stripe connected account.');
        }

        return $accountId;
    }

    private function razorpayRequest(PaymentProvider $provider): PendingRequest
    {
        $request = Http::acceptJson()->asJson()->timeout(20)->connectTimeout(5)->withBasicAuth(
            (string) $provider->payout_public_key,
            (string) $provider->payout_secret_key,
        );

        return $request->baseUrl('https://api.razorpay.com/v1');
    }

    private function stripeRequest(PaymentProvider $provider): PendingRequest
    {
        return Http::acceptJson()->timeout(20)->connectTimeout(5)
            ->withBasicAuth((string) $provider->payout_secret_key, '')
            ->baseUrl('https://api.stripe.com/v1');
    }

    private function cashfreeRequest(PaymentProvider $provider): PendingRequest
    {
        $baseUrl = $provider->payout_environment === 'test'
            ? 'https://sandbox.cashfree.com/payout'
            : 'https://api.cashfree.com/payout';

        return Http::acceptJson()->asJson()->timeout(20)->connectTimeout(5)
            ->withHeaders([
                'x-api-version' => '2024-01-01',
                'x-client-id' => $provider->payout_public_key,
                'x-client-secret' => $provider->payout_secret_key,
            ])
            ->baseUrl($baseUrl);
    }

    private function stripeIdempotencyKey(Refund $refund, string $operation): string
    {
        return $refund->uuid.'-'.$operation.'-'.$refund->payout_attempt;
    }

    private function amountPaise(Refund $refund): int
    {
        return (int) round((float) $refund->amount * 100);
    }

    private function safeRazorpayResponse(?array $payload): array
    {
        return array_intersect_key($payload ?? [], array_flip([
            'id', 'status', 'amount', 'currency', 'mode', 'purpose', 'reference_id',
            'utr', 'failure_reason', 'contact_id', 'fund_account_id',
        ]));
    }

    private function safeStripeResponse(?array $payload): array
    {
        return array_intersect_key($payload ?? [], array_flip([
            'id', 'object', 'status', 'amount', 'currency', 'destination', 'transfer_group',
            'failure_code', 'failure_message', 'arrival_date', 'created',
        ]));
    }

    private function safeCashfreeResponse(?array $payload): array
    {
        return array_intersect_key($payload ?? [], array_flip([
            'transfer_id', 'cf_transfer_id', 'status', 'status_code', 'status_description',
            'transfer_amount', 'transfer_currency', 'transfer_mode', 'transfer_utr',
            'transfer_time', 'event_time', 'fundsource_id', 'acknowledged',
        ]));
    }
}
