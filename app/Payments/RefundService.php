<?php

namespace App\Payments;

use App\Mail\OrderCreditNote;
use App\Models\Admin;
use App\Models\GehnaCoinTransaction;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Models\Refund;
use App\Models\ReturnRequest;
use App\Models\User;
use App\Support\GehnaCoinConversion;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class RefundService
{
    private const array RESERVED_STATUSES = ['processing', 'pending', 'processed'];

    public function __construct(private GatewayService $gateways, private PayoutGatewayService $payoutGateways) {}

    public function createRefund(Order $order, Admin $admin, string $method, string $amount, string $reason, ?int $returnRequestId = null): Refund
    {
        if (! in_array($method, ['razorpay', 'gehna_coins', 'bank_transfer'], true)) {
            throw ValidationException::withMessages(['method' => 'Choose a supported refund method.']);
        }

        $amountPaise = $this->amountToPaise($amount);
        if ($amountPaise < 1) {
            throw ValidationException::withMessages(['amount' => 'Refund amount must be at least ₹0.01.']);
        }
        if ($method === 'razorpay' && $amountPaise < 100) {
            throw ValidationException::withMessages(['amount' => 'Razorpay refunds must be at least ₹1.00.']);
        }
        $paisePerCoin = GehnaCoinConversion::paisePerCoin();
        if ($method === 'gehna_coins' && $amountPaise % $paisePerCoin !== 0) {
            $coinIncrement = number_format($paisePerCoin / 100, 2);
            $coinsPerRupee = GehnaCoinConversion::coinsPerRupee();
            throw ValidationException::withMessages(['amount' => "Gehna Coin refunds must use ₹{$coinIncrement} increments at {$coinsPerRupee} coins per rupee."]);
        }

        $refund = DB::transaction(function () use ($order, $admin, $method, $amountPaise, $reason, $returnRequestId, $paisePerCoin): Refund {
            $lockedOrder = Order::query()->with('paymentProvider')->lockForUpdate()->findOrFail($order->id);
            if ($lockedOrder->payment_status !== 'paid' || $lockedOrder->currency !== 'INR') {
                throw ValidationException::withMessages(['order' => 'Only paid INR orders can be refunded.']);
            }

            $totalPaise = $this->amountToPaise((string) $lockedOrder->total);
            $reservedPaise = $this->reservedRefundPaise($lockedOrder);
            if ($amountPaise > $totalPaise - $reservedPaise) {
                throw ValidationException::withMessages(['amount' => 'The refund amount exceeds the remaining refundable amount.']);
            }
            $this->validateReturnRefund($lockedOrder, $returnRequestId, $amountPaise, $method);

            $paymentTransaction = null;
            $gatewayPaymentId = null;
            if ($method === 'razorpay') {
                $provider = $lockedOrder->paymentProvider;
                if ($provider->slug !== 'razorpay') {
                    throw ValidationException::withMessages(['method' => 'Automatic Razorpay refunds are only available for Razorpay orders.']);
                }
                if (blank($provider->public_key) || blank($provider->secret_key)) {
                    throw ValidationException::withMessages(['method' => 'Configure the Razorpay public and secret keys before refunding.']);
                }

                $paymentTransaction = $lockedOrder->transactions()
                    ->where('payment_provider_id', $provider->id)
                    ->where('type', 'payment')
                    ->where('status', 'captured')
                    ->whereNotNull('gateway_payment_id')
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();
                if (! $paymentTransaction || blank($lockedOrder->gateway_payment_id)
                    || ! hash_equals((string) $lockedOrder->gateway_payment_id, (string) $paymentTransaction->gateway_payment_id)) {
                    throw ValidationException::withMessages(['method' => 'This order has no matching captured Razorpay payment.']);
                }
                $gatewayPaymentId = $paymentTransaction->gateway_payment_id;
            }

            $uuid = (string) Str::uuid();
            $refund = $lockedOrder->refunds()->create([
                'uuid' => $uuid,
                'payment_transaction_id' => $paymentTransaction?->id,
                'requested_by' => $admin->id,
                'method' => $method,
                'status' => match ($method) {
                    'bank_transfer' => 'pending',
                    'gehna_coins' => 'processing',
                    default => 'processing',
                },
                'amount' => $this->paiseToAmount($amountPaise),
                'currency' => $lockedOrder->currency,
                'gateway_payment_id' => $gatewayPaymentId,
                'receipt' => $method === 'razorpay' ? $uuid : null,
                'reason' => trim($reason),
                'return_request_id' => $returnRequestId,
                'payload' => $method === 'razorpay' ? ['request' => $this->razorpayPayload($uuid, $lockedOrder, $amountPaise, $reason)] : null,
            ]);

            if ($method === 'gehna_coins') {
                $user = User::query()->lockForUpdate()->findOrFail($lockedOrder->user_id);
                $coins = intdiv($amountPaise, $paisePerCoin);
                $user->gehna_coins += $coins;
                $user->save();

                GehnaCoinTransaction::query()->create([
                    'user_id' => $user->id,
                    'order_id' => $lockedOrder->id,
                    'refund_id' => $refund->id,
                    'coins' => $coins,
                    'balance_after' => $user->gehna_coins,
                    'type' => 'credit',
                    'description' => 'Refund for order #'.$lockedOrder->id,
                ]);
                $refund->update(['status' => 'processed', 'coins_credited' => $coins, 'processed_by' => $admin->id, 'processed_at' => now()]);
            }

            $this->syncOrderRefundState($lockedOrder, $refund);

            return $refund->refresh();
        });

        if ($method === 'razorpay') {
            return $this->submitRazorpayRefund($refund);
        }

        return $refund;
    }

    /** @param array<string, mixed> $destination */
    public function createProviderPayout(
        Order $order,
        Admin $admin,
        int $providerId,
        string $amount,
        string $reason,
        array $destination,
        ?int $returnRequestId = null,
    ): Refund {
        $amountPaise = $this->amountToPaise($amount);
        if ($amountPaise < 100) {
            throw ValidationException::withMessages(['amount' => 'Provider payouts must be at least ₹1.00.']);
        }

        $refund = DB::transaction(function () use ($order, $admin, $providerId, $amountPaise, $reason, $destination, $returnRequestId): Refund {
            $lockedOrder = Order::query()->with('user')->lockForUpdate()->findOrFail($order->id);
            if ($lockedOrder->payment_status !== 'paid' || $lockedOrder->currency !== 'INR') {
                throw ValidationException::withMessages(['order' => 'Only paid INR orders can be refunded.']);
            }

            $provider = PaymentProvider::query()->lockForUpdate()->findOrFail($providerId);
            if (! $provider->isPayoutReady()) {
                throw ValidationException::withMessages(['payout_provider_id' => 'This payout provider is not active or fully configured.']);
            }

            $totalPaise = $this->amountToPaise((string) $lockedOrder->total);
            $reservedPaise = $this->reservedRefundPaise($lockedOrder);
            if ($amountPaise > $totalPaise - $reservedPaise) {
                throw ValidationException::withMessages(['amount' => 'The refund amount exceeds the remaining refundable amount.']);
            }
            $this->validateReturnRefund($lockedOrder, $returnRequestId, $amountPaise, 'provider_payout');

            $payoutDestination = $this->validatedPayoutDestination($provider, $lockedOrder, $destination);
            $uuid = (string) Str::uuid();
            $refund = $lockedOrder->refunds()->create([
                'uuid' => $uuid,
                'requested_by' => $admin->id,
                'method' => 'provider_payout',
                'status' => 'processing',
                'amount' => $this->paiseToAmount($amountPaise),
                'currency' => $lockedOrder->currency,
                'reason' => trim($reason),
                'return_request_id' => $returnRequestId,
                'payout_provider_id' => $provider->id,
                'payout_reference_id' => $provider->slug === 'stripe' ? null : $this->payoutReference($uuid, 1),
                'payout_destination_type' => $provider->slug === 'stripe' ? 'stripe_connect' : $payoutDestination['type'],
                'payout_destination' => $payoutDestination,
                'payout_attempt' => 1,
                'payload' => ['payout_provider' => $provider->slug],
            ]);

            $this->syncOrderRefundState($lockedOrder, $refund);

            return $refund->refresh()->load(['order.user', 'payoutProvider']);
        });

        return $this->submitProviderPayout($refund);
    }

    public function retryRazorpayRefund(Refund $refund): Refund
    {
        $refund->loadMissing(['order.paymentProvider']);
        if ($refund->method !== 'razorpay' || $refund->status !== 'processing' || blank($refund->gateway_payment_id)) {
            throw ValidationException::withMessages(['refund' => 'Only an unresolved Razorpay refund can be retried.']);
        }

        return $this->submitRazorpayRefund($refund);
    }

    /** @param array<string, mixed> $destination */
    public function retryProviderPayout(Refund $refund, array $destination = []): Refund
    {
        $refund->loadMissing(['order.user', 'payoutProvider']);
        if ($refund->method !== 'provider_payout') {
            throw ValidationException::withMessages(['refund' => 'Only provider payouts can be retried through this action.']);
        }

        $retry = DB::transaction(function () use ($refund, $destination): Refund {
            $lockedRefund = Refund::query()->lockForUpdate()->findOrFail($refund->id);
            $order = Order::query()->with('user')->lockForUpdate()->findOrFail($lockedRefund->order_id);
            $provider = PaymentProvider::query()->lockForUpdate()->findOrFail($lockedRefund->payout_provider_id);
            if (! $provider->isPayoutReady()) {
                throw ValidationException::withMessages(['refund' => 'The payout provider is not active or fully configured.']);
            }

            if ($lockedRefund->status === 'processing') {
                return $lockedRefund->load(['order.user', 'payoutProvider']);
            }
            if (! in_array($lockedRefund->status, ['failed', 'reversed'], true)) {
                throw ValidationException::withMessages(['refund' => 'Only failed, reversed, or unresolved payouts can be retried.']);
            }

            $totalPaise = $this->amountToPaise((string) $order->total);
            $reservedPaise = $this->reservedRefundPaise($order);
            if ($lockedRefund->method === 'provider_payout' && filled($lockedRefund->gateway_transfer_id)
                && in_array($lockedRefund->status, ['failed', 'reversed'], true)) {
                $reservedPaise -= $this->amountToPaise((string) $lockedRefund->amount);
            }
            if ($this->amountToPaise((string) $lockedRefund->amount) > $totalPaise - $reservedPaise) {
                throw ValidationException::withMessages(['refund' => 'The order no longer has enough refundable balance to retry this payout.']);
            }

            $storedDestination = $lockedRefund->payout_destination ?? [];
            $retryDestination = $provider->slug === 'stripe'
                ? $this->validatedPayoutDestination($provider, $order, $storedDestination)
                : $this->validatedPayoutDestination($provider, $order, array_filter($destination) ? $destination : $storedDestination);

            $payload = $lockedRefund->payload ?? [];
            $attemptHistory = $payload['payout_attempt_history'] ?? [];
            if (filled($lockedRefund->gateway_payout_id)) {
                $attemptHistory[] = [
                    'attempt' => $lockedRefund->payout_attempt,
                    'gateway_payout_id' => $lockedRefund->gateway_payout_id,
                    'status' => $lockedRefund->status,
                ];
            }
            $payload['payout_attempt_history'] = $attemptHistory;

            $lockedRefund->update([
                'status' => 'processing',
                'payout_attempt' => $lockedRefund->payout_attempt + 1,
                'payout_reference_id' => $provider->slug === 'stripe'
                    ? null
                    : $this->payoutReference($lockedRefund->uuid, $lockedRefund->payout_attempt + 1),
                'gateway_payout_id' => null,
                'payout_contact_id' => null,
                'payout_fund_account_id' => null,
                'gateway_transfer_id' => $provider->slug === 'stripe' ? $lockedRefund->gateway_transfer_id : null,
                'payout_destination' => $retryDestination,
                'payout_destination_type' => $provider->slug === 'stripe' ? 'stripe_connect' : $retryDestination['type'],
                'payload' => $payload,
            ]);
            $this->syncOrderRefundState($order, $lockedRefund);

            return $lockedRefund->refresh()->load(['order.user', 'payoutProvider']);
        });

        return $this->submitProviderPayout($retry);
    }

    /** @param array<string, mixed> $payload */
    public function updateRazorpayRefund(Refund $refund, string $status, array $payload, ?string $gatewayRefundId): Refund
    {
        if ($refund->method !== 'razorpay') {
            throw ValidationException::withMessages(['refund' => 'Only Razorpay refunds can be updated by a gateway event.']);
        }
        if (! in_array($status, ['pending', 'processed', 'failed'], true)) {
            throw ValidationException::withMessages(['refund' => 'Razorpay returned an unsupported refund status.']);
        }

        return DB::transaction(function () use ($refund, $status, $payload, $gatewayRefundId): Refund {
            $lockedRefund = Refund::query()->lockForUpdate()->findOrFail($refund->id);
            $order = Order::query()->lockForUpdate()->findOrFail($lockedRefund->order_id);

            if (filled($gatewayRefundId) && filled($lockedRefund->gateway_refund_id)
                && ! hash_equals((string) $lockedRefund->gateway_refund_id, $gatewayRefundId)) {
                throw ValidationException::withMessages(['refund' => 'The Razorpay refund ID does not match this record.']);
            }

            $currentStatus = $lockedRefund->status;
            if ($currentStatus !== 'processed' && ($currentStatus !== 'failed' || $status === 'processed')) {
                $lockedRefund->status = $status;
            }
            if (filled($gatewayRefundId)) {
                $lockedRefund->gateway_refund_id = $gatewayRefundId;
            }
            $lockedRefund->payload = array_merge($lockedRefund->payload ?? [], ['razorpay_webhook' => $payload]);
            if ($lockedRefund->status === 'processed') {
                $lockedRefund->processed_at ??= now();
            }
            $lockedRefund->save();

            $this->syncOrderRefundState($order, $lockedRefund);

            return $lockedRefund->refresh();
        });
    }

    /** @param array<string, mixed> $payload */
    public function updateProviderPayout(
        Refund $refund,
        string $status,
        array $payload,
        ?string $gatewayPayoutId,
        ?string $gatewayTransferId = null,
    ): Refund {
        if ($refund->method !== 'provider_payout') {
            throw ValidationException::withMessages(['refund' => 'Only provider payouts can be updated by this gateway event.']);
        }
        if (! in_array($status, ['processing', 'pending', 'processed', 'failed', 'reversed'], true)) {
            throw ValidationException::withMessages(['refund' => 'The payout provider returned an unsupported status.']);
        }

        return DB::transaction(function () use ($refund, $status, $payload, $gatewayPayoutId, $gatewayTransferId): Refund {
            $lockedRefund = Refund::query()->lockForUpdate()->findOrFail($refund->id);
            $order = Order::query()->lockForUpdate()->findOrFail($lockedRefund->order_id);

            if (filled($gatewayPayoutId) && filled($lockedRefund->gateway_payout_id)
                && ! hash_equals((string) $lockedRefund->gateway_payout_id, $gatewayPayoutId)) {
                throw ValidationException::withMessages(['refund' => 'The payout ID does not match this refund attempt.']);
            }
            if (filled($gatewayTransferId) && filled($lockedRefund->gateway_transfer_id)
                && ! hash_equals((string) $lockedRefund->gateway_transfer_id, $gatewayTransferId)) {
                throw ValidationException::withMessages(['refund' => 'The Stripe transfer ID does not match this refund attempt.']);
            }

            $currentStatus = $lockedRefund->status;
            $shouldUpdateStatus = match ($currentStatus) {
                'processed' => $status === 'reversed',
                'reversed' => false,
                'failed' => $status === 'processed',
                default => true,
            };
            if ($shouldUpdateStatus) {
                $lockedRefund->status = $status;
            }
            if (filled($gatewayPayoutId)) {
                $lockedRefund->gateway_payout_id = $gatewayPayoutId;
            }
            if (filled($gatewayTransferId)) {
                $lockedRefund->gateway_transfer_id = $gatewayTransferId;
            }
            $lockedRefund->payload = array_merge($lockedRefund->payload ?? [], ['payout_last_event' => $payload]);
            if ($lockedRefund->status === 'processed') {
                $lockedRefund->processed_at ??= now();
                $provider = PaymentProvider::query()->find($lockedRefund->payout_provider_id);
                if ($provider?->slug !== 'stripe') {
                    $lockedRefund->payout_destination = null;
                }
            }
            $lockedRefund->save();
            $this->syncOrderRefundState($order, $lockedRefund);

            return $lockedRefund->refresh();
        });
    }

    public function completeManualTransfer(Refund $refund, Admin $admin): Refund
    {
        return DB::transaction(function () use ($refund, $admin): Refund {
            $lockedRefund = Refund::query()->lockForUpdate()->findOrFail($refund->id);
            if ($lockedRefund->method !== 'bank_transfer' || $lockedRefund->status !== 'pending') {
                throw ValidationException::withMessages(['refund' => 'Only pending bank or UPI refunds can be marked complete.']);
            }

            $order = Order::query()->lockForUpdate()->findOrFail($lockedRefund->order_id);
            $lockedRefund->update([
                'status' => 'processed',
                'processed_by' => $admin->id,
                'processed_at' => now(),
            ]);
            $this->syncOrderRefundState($order, $lockedRefund);

            return $lockedRefund->refresh();
        });
    }

    public function sendCreditNoteIfNeeded(Refund $refund): bool
    {
        return Cache::lock('refund-credit-note:'.$refund->id, 30)->block(5, function () use ($refund): bool {
            $refund->refresh()->loadMissing('order');
            if ($refund->status !== 'processed' || $refund->credit_note_sent_at) {
                return false;
            }

            Mail::to($refund->order->customer_email)->send(new OrderCreditNote($refund));
            $refund->update(['credit_note_sent_at' => now()]);

            return true;
        });
    }

    private function submitProviderPayout(Refund $refund): Refund
    {
        $refund->loadMissing(['order.user', 'payoutProvider']);
        $provider = $refund->payoutProvider;

        try {
            if ($provider->slug === 'razorpay') {
                if (blank($refund->payout_contact_id)) {
                    $contactId = $this->payoutGateways->createRazorpayContact($refund);
                    $refund->update(['payout_contact_id' => $contactId]);
                    $refund->refresh();
                }
                if (blank($refund->payout_fund_account_id)) {
                    $fundAccountId = $this->payoutGateways->createRazorpayFundAccount($refund, $refund->payout_contact_id);
                    $refund->update(['payout_fund_account_id' => $fundAccountId]);
                    $refund->refresh();
                }

                $response = $this->payoutGateways->createRazorpayPayout($refund, $refund->payout_fund_account_id);
                $payoutId = $response['id'] ?? null;
                $validResponse = filled($payoutId)
                    && (int) ($response['amount'] ?? -1) === $this->amountToPaise((string) $refund->amount)
                    && strtoupper((string) ($response['currency'] ?? '')) === $refund->currency
                    && ($response['fund_account_id'] ?? null) === $refund->payout_fund_account_id
                    && ($response['reference_id'] ?? null) === $refund->payout_reference_id;
                if (! $validResponse) {
                    Log::warning('RazorpayX payout response did not match the submitted refund.', ['refund_id' => $refund->id]);

                    return $refund->refresh();
                }

                return $this->updateProviderPayout(
                    $refund,
                    $this->mapPayoutStatus('razorpay', (string) ($response['status'] ?? '')),
                    $response,
                    (string) $payoutId,
                );
            }

            if ($provider->slug === 'stripe') {
                $accountId = $refund->payout_destination['stripe_connect_account_id'] ?? null;
                if (blank($refund->gateway_transfer_id)) {
                    $transfer = $this->payoutGateways->createStripeTransfer($refund);
                    $transferId = $transfer['id'] ?? null;
                    if (! is_string($transferId) || (int) ($transfer['amount'] ?? -1) !== $this->amountToPaise((string) $refund->amount)
                        || strtolower((string) ($transfer['currency'] ?? '')) !== strtolower($refund->currency)
                        || ($transfer['destination'] ?? null) !== $accountId) {
                        Log::warning('Stripe transfer response did not match the submitted refund.', ['refund_id' => $refund->id]);

                        return $refund->refresh();
                    }

                    $refund->update([
                        'gateway_transfer_id' => $transferId,
                        'payload' => array_merge($refund->payload ?? [], ['stripe_transfer' => $transfer]),
                    ]);
                    $refund->refresh();
                }

                $response = $this->payoutGateways->createStripePayout($refund);
                $payoutId = $response['id'] ?? null;
                if (! is_string($payoutId) || (int) ($response['amount'] ?? -1) !== $this->amountToPaise((string) $refund->amount)
                    || strtolower((string) ($response['currency'] ?? '')) !== strtolower($refund->currency)) {
                    Log::warning('Stripe payout response did not match the submitted refund.', ['refund_id' => $refund->id]);

                    return $refund->refresh();
                }

                return $this->updateProviderPayout(
                    $refund,
                    $this->mapPayoutStatus('stripe', (string) ($response['status'] ?? '')),
                    $response,
                    $payoutId,
                    $refund->gateway_transfer_id,
                );
            }

            $response = $this->payoutGateways->createCashfreePayout($refund);
            $payoutId = $response['cf_transfer_id'] ?? $response['transfer_id'] ?? null;
            $responseAmount = isset($response['transfer_amount'])
                ? (int) round((float) $response['transfer_amount'] * 100)
                : -1;
            if (($response['transfer_id'] ?? null) !== $refund->payout_reference_id
                || ! filled($payoutId)
                || $responseAmount !== $this->amountToPaise((string) $refund->amount)) {
                Log::warning('Cashfree payout response did not match the submitted refund.', ['refund_id' => $refund->id]);

                return $refund->refresh();
            }

            return $this->updateProviderPayout(
                $refund,
                $this->mapPayoutStatus('cashfree', (string) ($response['status'] ?? ''), $response),
                $response,
                (string) $payoutId,
            );
        } catch (RequestException $exception) {
            $statusCode = $exception->response->status();
            $definitiveRejection = $exception->response->clientError() && ! in_array($statusCode, [408, 409, 429], true);
            $failure = ['http_status' => $statusCode, 'code' => $this->providerErrorCode($exception->response->json())];
            $updated = $this->updateProviderPayout(
                $refund,
                $definitiveRejection ? 'failed' : 'processing',
                $failure,
                null,
            );
            Log::warning('Payout provider request did not complete successfully.', [
                'refund_id' => $refund->id,
                'provider' => $provider->slug,
                'http_status' => $statusCode,
                'refund_status' => $updated->status,
            ]);

            return $updated;
        } catch (ConnectionException) {
            $updated = $this->updateProviderPayout(
                $refund,
                'processing',
                ['submission_error' => 'The provider response could not be confirmed.'],
                null,
            );
            Log::warning('Payout provider response could not be confirmed.', [
                'refund_id' => $refund->id,
                'provider' => $provider->slug,
            ]);

            return $updated;
        } catch (RuntimeException $exception) {
            $updated = $this->updateProviderPayout(
                $refund,
                'processing',
                ['submission_error' => $exception->getMessage()],
                null,
            );
            Log::warning('Payout provider returned an invalid response.', [
                'refund_id' => $refund->id,
                'provider' => $provider->slug,
                'error' => $exception->getMessage(),
            ]);

            return $updated;
        }
    }

    private function submitRazorpayRefund(Refund $refund): Refund
    {
        try {
            $payload = $this->gateways->createRazorpayRefund($refund);
        } catch (RequestException $exception) {
            $responsePayload = $exception->response->json();
            $currentPayload = $refund->payload ?? [];
            $currentPayload['razorpay_error'] = is_array($responsePayload) ? $responsePayload : ['message' => 'Razorpay rejected the refund request.'];

            $statusCode = $exception->response->status();
            $definitiveRejection = $exception->response->clientError() && ! in_array($statusCode, [408, 409, 429], true);
            $refund->update([
                'status' => $definitiveRejection ? 'failed' : 'processing',
                'payload' => $currentPayload,
            ]);
            $this->refreshOrderRefundState($refund);
            Log::warning('Razorpay refund request did not complete successfully.', [
                'refund_id' => $refund->id,
                'http_status' => $statusCode,
                'refund_status' => $refund->status,
            ]);

            return $refund->refresh();
        } catch (ConnectionException $exception) {
            $currentPayload = $refund->payload ?? [];
            $currentPayload['submission_error'] = 'The response from Razorpay could not be confirmed.';
            $refund->update(['status' => 'processing', 'payload' => $currentPayload]);
            Log::warning('Razorpay refund response could not be confirmed.', ['refund_id' => $refund->id]);

            return $refund->refresh();
        } catch (RuntimeException $exception) {
            $currentPayload = $refund->payload ?? [];
            $currentPayload['submission_error'] = $exception->getMessage();
            $refund->update(['status' => 'processing', 'payload' => $currentPayload]);
            Log::warning('Razorpay refund response was invalid.', ['refund_id' => $refund->id, 'error' => $exception->getMessage()]);

            return $refund->refresh();
        }

        $gatewayRefundId = $payload['id'] ?? null;
        $responseMatchesRequest = filled($gatewayRefundId)
            && ($payload['payment_id'] ?? null) === $refund->gateway_payment_id
            && (int) ($payload['amount'] ?? -1) === $this->amountToPaise((string) $refund->amount)
            && strtoupper((string) ($payload['currency'] ?? '')) === $refund->currency
            && in_array($payload['status'] ?? null, ['pending', 'processed', 'failed'], true);

        $currentPayload = $refund->payload ?? [];
        $currentPayload['razorpay_response'] = $payload;
        $refund->update([
            'gateway_refund_id' => filled($gatewayRefundId) ? $gatewayRefundId : $refund->gateway_refund_id,
            'payload' => $currentPayload,
        ]);

        if (! $responseMatchesRequest) {
            Log::warning('Razorpay refund response did not match the submitted refund.', ['refund_id' => $refund->id]);

            return $refund->refresh();
        }

        return $this->updateRazorpayRefund($refund, $payload['status'], $payload, $gatewayRefundId);
    }

    private function syncOrderRefundState(Order $order, Refund $refund): void
    {
        $processedPaise = (int) round((float) $order->refunds()->where('status', 'processed')->sum('amount') * 100);
        $totalPaise = $this->amountToPaise((string) $order->total);
        $hasPendingRefunds = $order->refunds()->where(function ($query): void {
            $query->whereIn('status', ['processing', 'pending'])
                ->orWhere(function ($query): void {
                    $query->where('method', 'provider_payout')
                        ->whereNotNull('gateway_transfer_id')
                        ->whereIn('status', ['failed', 'reversed']);
                });
        })->exists();

        $order->refunded_total = $this->paiseToAmount($processedPaise);
        $order->refund_status = match (true) {
            $processedPaise >= $totalPaise => 'refunded',
            $hasPendingRefunds => 'pending',
            $processedPaise > 0 => 'partially_refunded',
            default => 'none',
        };
        $order->save();

        if ($refund->return_request_id) {
            $returnRequest = ReturnRequest::query()->find($refund->return_request_id);
            if ($returnRequest) {
                $requestedPaise = (int) round($returnRequest->items()->join('order_items', 'order_items.id', '=', 'return_request_items.order_item_id')->sum(DB::raw('order_items.unit_price * return_request_items.quantity')) * 100);
                $returnPaidPaise = (int) round((float) $returnRequest->refunds()->where('status', 'processed')->sum('amount') * 100);
                $returnRequest->update(['status' => match (true) {
                    $returnPaidPaise >= $requestedPaise => 'refunded',
                    $returnPaidPaise > 0 => 'partially_refunded',
                    default => 'approved',
                }]);
            }
        }

        if ($processedPaise >= $totalPaise && $totalPaise > 0 && $order->stock_deducted_at && ! $order->inventory_restocked_at) {
            $this->restockOrder($order, $refund);
        }
    }

    private function validateReturnRefund(Order $order, ?int $returnRequestId, int $amountPaise, string $method): void
    {
        if (! $returnRequestId) {
            return;
        }

        $returnRequest = ReturnRequest::query()->lockForUpdate()->find($returnRequestId);
        if (! $returnRequest || $returnRequest->order_id !== $order->id || ! in_array($returnRequest->status, ['approved', 'partially_refunded'], true)) {
            throw ValidationException::withMessages(['return_request_id' => 'Choose an approved return request for this order.']);
        }
        if (($returnRequest->payout_method === 'gehna_coins') !== ($method === 'gehna_coins')) {
            throw ValidationException::withMessages(['method' => 'The refund method must match the payout method selected for this return.']);
        }
        $requestedPaise = (int) round($returnRequest->items()->join('order_items', 'order_items.id', '=', 'return_request_items.order_item_id')->sum(DB::raw('order_items.unit_price * return_request_items.quantity')) * 100);
        $reservedPaise = (int) round((float) $returnRequest->refunds()->where(function ($query): void {
            $query->whereIn('status', self::RESERVED_STATUSES)
                ->orWhere(function ($query): void {
                    $query->where('method', 'provider_payout')->whereNotNull('gateway_transfer_id')->whereIn('status', ['failed', 'reversed']);
                });
        })->sum('amount') * 100);
        if ($amountPaise > $requestedPaise - $reservedPaise) {
            throw ValidationException::withMessages(['amount' => 'The refund amount exceeds the remaining value of this return request.']);
        }
    }

    private function refreshOrderRefundState(Refund $refund): void
    {
        DB::transaction(function () use ($refund): void {
            $order = Order::query()->lockForUpdate()->findOrFail($refund->order_id);
            $this->syncOrderRefundState($order, $refund->refresh());
        });
    }

    private function restockOrder(Order $order, Refund $refund): void
    {
        $items = $order->items()->orderBy('product_id')->get();
        $products = Product::query()
            ->whereIn('id', $items->pluck('product_id')->filter()->unique())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($items as $item) {
            $product = $products->get($item->product_id);
            if (! $product || ! $product->manage_stock) {
                continue;
            }

            $before = $product->stock_quantity;
            $after = $before + $item->quantity;
            $product->increment('stock_quantity', $item->quantity);
            InventoryMovement::query()->create([
                'product_id' => $product->id,
                'admin_id' => $refund->requested_by,
                'type' => 'refund',
                'quantity' => $item->quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference' => 'Full refund for order #'.$order->id,
                'note' => 'Refund '.$refund->uuid,
            ]);
        }

        $order->inventory_restocked_at = now();
        $order->save();
    }

    private function reservedRefundPaise(Order $order): int
    {
        $reservedAmount = $order->refunds()->where(function ($query): void {
            $query->whereIn('status', self::RESERVED_STATUSES)
                ->orWhere(function ($query): void {
                    $query->where('method', 'provider_payout')
                        ->whereNotNull('gateway_transfer_id')
                        ->whereIn('status', ['failed', 'reversed']);
                });
        })->sum('amount');

        return (int) round((float) $reservedAmount * 100);
    }

    /** @param array<string, mixed> $destination
     * @return array<string, string>
     */
    private function validatedPayoutDestination(PaymentProvider $provider, Order $order, array $destination): array
    {
        if ($provider->slug === 'stripe') {
            $accountId = $order->user?->stripe_connect_account_id;
            if (! is_string($accountId) || ! preg_match('/^acct_[A-Za-z0-9]+$/', $accountId)) {
                throw ValidationException::withMessages(['payout_provider_id' => 'This customer does not have a valid Stripe connected account ID.']);
            }

            return ['stripe_connect_account_id' => $accountId];
        }

        $validator = validator($destination, [
            'type' => ['required', Rule::in(['bank_account', 'vpa'])],
            'beneficiary_name' => ['required', 'string', 'min:3', 'max:100'],
            'account_number' => ['nullable', 'string', 'max:18', 'regex:/^[A-Za-z0-9]{9,18}$/'],
            'ifsc' => ['nullable', 'string', 'regex:/^[A-Za-z]{4}0[A-Za-z0-9]{6}$/'],
            'vpa' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+$/'],
        ]);
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
        $data = $validator->validated();
        $namePattern = $provider->slug === 'cashfree'
            ? '/^[\\pL\\pM ]{3,100}$/u'
            : "/^[\\pL\\pM .'-]{3,100}$/u";
        if (! preg_match($namePattern, $data['beneficiary_name'])) {
            throw ValidationException::withMessages(['beneficiary_name' => 'Enter a valid beneficiary name.']);
        }

        if ($data['type'] === 'bank_account') {
            if (blank($data['account_number'] ?? null) || blank($data['ifsc'] ?? null)) {
                throw ValidationException::withMessages([
                    'account_number' => 'Enter the beneficiary bank account number and IFSC.',
                ]);
            }

            return [
                'type' => 'bank_account',
                'beneficiary_name' => trim($data['beneficiary_name']),
                'account_number' => strtoupper(trim($data['account_number'])),
                'ifsc' => strtoupper(trim($data['ifsc'])),
            ];
        }

        if (blank($data['vpa'] ?? null)) {
            throw ValidationException::withMessages(['vpa' => 'Enter the beneficiary UPI ID.']);
        }

        return [
            'type' => 'vpa',
            'beneficiary_name' => trim($data['beneficiary_name']),
            'vpa' => strtolower(trim($data['vpa'])),
        ];
    }

    private function mapPayoutStatus(string $provider, string $status, array $payload = []): string
    {
        $status = strtolower($status);

        return match ($provider) {
            'razorpay' => match ($status) {
                'processed' => 'processed',
                'failed', 'rejected', 'cancelled' => 'failed',
                'reversed' => 'reversed',
                'queued', 'pending' => 'pending',
                default => 'processing',
            },
            'stripe' => match ($status) {
                'paid' => 'processed',
                'failed', 'canceled' => 'failed',
                'reversed' => 'reversed',
                'pending', 'in_transit' => 'pending',
                default => 'processing',
            },
            'cashfree' => match (true) {
                in_array($status, ['failed', 'rejected', 'transfer_failed', 'transfer_rejected'], true) => 'failed',
                in_array($status, ['reversed', 'transfer_reversed'], true) => 'reversed',
                ($payload['event'] ?? null) === 'TRANSFER_ACKNOWLEDGED'
                    && in_array($status, ['success', 'completed'], true) => 'processed',
                in_array($status, ['pending', 'received', 'approval_pending'], true) => 'pending',
                ($payload['status_code'] ?? null) === 'COMPLETED'
                    && in_array($status, ['success', 'completed'], true) => 'processed',
                in_array($status, ['success', 'completed', 'transfer_acknowledged'], true)
                    && (bool) ($payload['acknowledged'] ?? false) => 'processed',
                in_array($status, ['success', 'completed', 'transfer_acknowledged'], true) => 'pending',
                default => 'processing',
            },
            default => 'processing',
        };
    }

    private function payoutReference(string $uuid, int $attempt): string
    {
        return 'rf'.substr(hash('sha256', $uuid.'-'.$attempt), 0, 30);
    }

    private function providerErrorCode(mixed $payload): ?string
    {
        if (! is_array($payload)) {
            return null;
        }
        $code = data_get($payload, 'error.code') ?? data_get($payload, 'code');

        return is_string($code) ? mb_substr($code, 0, 100) : null;
    }

    /** @return array<string, mixed> */
    private function razorpayPayload(string $uuid, Order $order, int $amountPaise, string $reason): array
    {
        return [
            'amount' => $amountPaise,
            'speed' => 'normal',
            'receipt' => $uuid,
            'notes' => [
                'refund_uuid' => $uuid,
                'order_id' => (string) $order->id,
                'reason' => mb_substr(trim($reason), 0, 255),
            ],
        ];
    }

    private function amountToPaise(string $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    private function paiseToAmount(int $amountPaise): string
    {
        return number_format($amountPaise / 100, 2, '.', '');
    }
}
