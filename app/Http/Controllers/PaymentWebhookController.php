<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\PaymentTransaction;
use App\Models\Refund;
use App\Payments\CheckoutService;
use App\Payments\GatewayService;
use App\Payments\RefundService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PaymentWebhookController extends Controller
{
    public function stripe(Request $request, CheckoutService $checkout): JsonResponse
    {
        $provider = PaymentProvider::query()->where('slug', 'stripe')->firstOrFail();
        if (blank($provider->webhook_secret) || ! $this->validStripeSignature($request, $provider->webhook_secret)) {
            return response()->json(['message' => 'Invalid signature.'], 400);
        }

        $event = $request->json()->all();
        if (! in_array($event['type'] ?? '', ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            return response()->json(['received' => true]);
        }
        $session = $event['data']['object'] ?? [];
        $order = Order::query()->where('gateway_session_id', $session['id'] ?? null)->where('payment_provider_id', $provider->id)->first();
        if (! $order || ($session['payment_status'] ?? null) !== 'paid' || (string) ($session['client_reference_id'] ?? '') !== (string) $order->id
            || (int) ($session['amount_total'] ?? -1) !== (int) round((float) $order->total * 100) || strtolower($session['currency'] ?? '') !== 'inr') {
            return response()->json(['message' => 'Payment details do not match.'], 422);
        }
        $this->recordEvent($order, 'stripe:'.($event['id'] ?? hash('sha256', $request->getContent())), $event);
        $checkout->complete($order, $session['payment_intent'] ?? $session['id']);

        return response()->json(['received' => true]);
    }

    public function razorpay(Request $request, CheckoutService $checkout, GatewayService $gateways, RefundService $refunds): JsonResponse
    {
        $provider = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();
        $signature = (string) $request->header('X-Razorpay-Signature');
        $expected = hash_hmac('sha256', $request->getContent(), (string) $provider->webhook_secret);
        if (blank($provider->webhook_secret) || ! hash_equals($expected, $signature)) {
            return response()->json(['message' => 'Invalid signature.'], 400);
        }

        $event = $request->json()->all();
        $eventName = $event['event'] ?? '';
        if (in_array($eventName, ['refund.created', 'refund.processed', 'refund.failed', 'refund.speed_changed'], true)) {
            $refundEntity = $event['payload']['refund']['entity'] ?? [];
            $paymentEntity = $event['payload']['payment']['entity'] ?? [];
            $gatewayRefundId = $refundEntity['id'] ?? null;
            $gatewayPaymentId = $paymentEntity['id'] ?? $refundEntity['payment_id'] ?? null;
            $receipt = $refundEntity['receipt'] ?? null;

            if (blank($gatewayRefundId) || blank($gatewayPaymentId)) {
                return response()->json(['message' => 'Refund event is missing its gateway identifiers.'], 422);
            }

            $refund = Refund::query()
                ->where('method', 'razorpay')
                ->where('gateway_payment_id', $gatewayPaymentId)
                ->where(function ($query) use ($gatewayRefundId, $receipt): void {
                    $query->where('gateway_refund_id', $gatewayRefundId);
                    if (filled($receipt)) {
                        $query->orWhere('receipt', $receipt);
                    }
                })
                ->first();

            if (! $refund) {
                return response()->json(['received' => true]);
            }

            if ((int) ($refundEntity['amount'] ?? -1) !== (int) round((float) $refund->amount * 100)
                || strtoupper((string) ($refundEntity['currency'] ?? '')) !== $refund->currency) {
                return response()->json(['message' => 'Refund event details do not match.'], 422);
            }

            $status = match ($eventName) {
                'refund.processed' => 'processed',
                'refund.failed' => 'failed',
                default => in_array($refundEntity['status'] ?? null, ['pending', 'processed', 'failed'], true)
                    ? $refundEntity['status']
                    : 'pending',
            };
            $updatedRefund = $refunds->updateRazorpayRefund($refund, $status, $event, $gatewayRefundId);

            if ($updatedRefund->status === 'processed') {
                try {
                    $refunds->sendCreditNoteIfNeeded($updatedRefund);
                } catch (TransportExceptionInterface $exception) {
                    Log::error('Processed Razorpay refund credit note email failed.', [
                        'refund_id' => $updatedRefund->id,
                        'error' => $exception->getMessage(),
                    ]);

                    return response()->json(['message' => 'Refund was processed; credit note email delivery will be retried.'], 503);
                }
            }

            return response()->json(['received' => true]);
        }

        if ($eventName !== 'payment.captured') {
            return response()->json(['received' => true]);
        }
        $payment = $event['payload']['payment']['entity'] ?? [];
        $order = Order::query()->where('gateway_order_id', $payment['order_id'] ?? null)->where('payment_provider_id', $provider->id)->first();
        if (! $order || blank($payment['id'] ?? null) || ! $gateways->razorpayIsCaptured($order, $payment['id'])) {
            return response()->json(['message' => 'Payment details do not match.'], 422);
        }
        $this->recordEvent($order, 'razorpay:'.($request->header('X-Razorpay-Event-Id') ?: hash('sha256', $request->getContent())), $event);
        $checkout->complete($order, $payment['id']);

        return response()->json(['received' => true]);
    }

    public function razorpayPayout(Request $request, RefundService $refunds): JsonResponse
    {
        $provider = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();
        $secret = (string) $provider->payout_webhook_secret;
        $signature = (string) $request->header('X-Razorpay-Signature');
        if (blank($secret) || ! hash_equals(hash_hmac('sha256', $request->getContent(), $secret), $signature)) {
            return response()->json(['message' => 'Invalid signature.'], 400);
        }

        $event = $request->json()->all();
        $eventName = $event['event'] ?? '';
        if (! in_array($eventName, ['payout.queued', 'payout.pending', 'payout.processed', 'payout.failed', 'payout.reversed'], true)) {
            return response()->json(['received' => true]);
        }
        $payout = $event['payload']['payout']['entity'] ?? [];
        $payoutId = $payout['id'] ?? null;
        $referenceId = $payout['reference_id'] ?? null;
        if (blank($payoutId) || blank($referenceId)) {
            return response()->json(['message' => 'Payout event is missing its gateway identifiers.'], 422);
        }

        $refund = Refund::query()
            ->where('method', 'provider_payout')
            ->where('payout_provider_id', $provider->id)
            ->where(function ($query) use ($payoutId, $referenceId): void {
                $query->where('gateway_payout_id', $payoutId)->orWhere('payout_reference_id', $referenceId);
            })
            ->first();
        if (! $refund) {
            return response()->json(['received' => true]);
        }
        if (! hash_equals((string) $refund->payout_reference_id, (string) $referenceId)
            || (filled($refund->gateway_payout_id) && ! hash_equals((string) $refund->gateway_payout_id, (string) $payoutId))
            || (int) ($payout['amount'] ?? -1) !== (int) round((float) $refund->amount * 100)
            || strtoupper((string) ($payout['currency'] ?? '')) !== $refund->currency
            || (filled($refund->payout_fund_account_id) && ($payout['fund_account_id'] ?? null) !== $refund->payout_fund_account_id)) {
            return response()->json(['message' => 'Payout event details do not match.'], 422);
        }

        $status = match ($eventName) {
            'payout.processed' => 'processed',
            'payout.failed' => 'failed',
            'payout.reversed' => 'reversed',
            default => 'pending',
        };
        $safePayload = array_intersect_key($payout, array_flip([
            'id', 'status', 'amount', 'currency', 'mode', 'purpose', 'reference_id', 'utr',
            'failure_reason', 'fund_account_id',
        ]));
        $updatedRefund = $refunds->updateProviderPayout($refund, $status, [
            'event' => $eventName,
            'payout' => $safePayload,
        ], (string) $payoutId);

        return $this->payoutProcessedResponse($updatedRefund, $refunds);
    }

    public function stripePayout(Request $request, RefundService $refunds): JsonResponse
    {
        $provider = PaymentProvider::query()->where('slug', 'stripe')->firstOrFail();
        if (blank($provider->payout_webhook_secret) || ! $this->validStripeSignature($request, $provider->payout_webhook_secret)) {
            return response()->json(['message' => 'Invalid signature.'], 400);
        }

        $event = $request->json()->all();
        $eventName = $event['type'] ?? '';
        if (! in_array($eventName, ['payout.paid', 'payout.failed', 'payout.canceled'], true)) {
            return response()->json(['received' => true]);
        }
        $payout = $event['data']['object'] ?? [];
        $accountId = $event['account'] ?? null;
        $refund = Refund::query()
            ->where('method', 'provider_payout')
            ->where('payout_provider_id', $provider->id)
            ->where('uuid', data_get($payout, 'metadata.refund_uuid'))
            ->first();
        if (! $refund) {
            return response()->json(['received' => true]);
        }
        $destination = $refund->payout_destination ?? [];
        $payoutId = $payout['id'] ?? null;
        if (! is_string($accountId) || $accountId !== ($destination['stripe_connect_account_id'] ?? null)
            || ! is_string($payoutId)
            || (filled($refund->gateway_payout_id) && ! hash_equals((string) $refund->gateway_payout_id, $payoutId))
            || (int) ($payout['amount'] ?? -1) !== (int) round((float) $refund->amount * 100)
            || strtolower((string) ($payout['currency'] ?? '')) !== strtolower($refund->currency)) {
            return response()->json(['message' => 'Payout event details do not match.'], 422);
        }

        $status = match ($eventName) {
            'payout.paid' => 'processed',
            default => 'failed',
        };
        $safePayload = array_intersect_key($payout, array_flip([
            'id', 'object', 'status', 'amount', 'currency', 'destination', 'failure_code',
            'failure_message', 'arrival_date', 'created',
        ]));
        $updatedRefund = $refunds->updateProviderPayout(
            $refund,
            $status,
            ['event' => $eventName, 'payout' => $safePayload, 'account' => $accountId],
            $payoutId,
            $refund->gateway_transfer_id,
        );

        return $this->payoutProcessedResponse($updatedRefund, $refunds);
    }

    public function cashfreePayout(Request $request, RefundService $refunds): JsonResponse
    {
        $provider = PaymentProvider::query()->where('slug', 'cashfree')->firstOrFail();
        $secret = (string) $provider->payout_secret_key;
        $timestamp = (string) $request->header('X-Webhook-Timestamp');
        $signature = (string) $request->header('X-Webhook-Signature');
        $expected = base64_encode(hash_hmac('sha256', $timestamp.$request->getContent(), $secret, true));
        if (blank($secret) || blank($timestamp) || ! hash_equals($expected, $signature)) {
            return response()->json(['message' => 'Invalid signature.'], 400);
        }

        $event = $request->json()->all();
        $eventName = $event['type'] ?? '';
        if (! in_array($eventName, ['TRANSFER_ACKNOWLEDGED', 'TRANSFER_SUCCESS', 'TRANSFER_FAILED', 'TRANSFER_REVERSED', 'TRANSFER_REJECTED'], true)) {
            return response()->json(['received' => true]);
        }
        $transfer = $event['data'] ?? [];
        $transferId = $transfer['transfer_id'] ?? null;
        $cashfreeTransferId = $transfer['cf_transfer_id'] ?? null;
        if (blank($transferId)) {
            return response()->json(['message' => 'Transfer event is missing its transfer ID.'], 422);
        }

        $refund = Refund::query()
            ->where('method', 'provider_payout')
            ->where('payout_provider_id', $provider->id)
            ->where('payout_reference_id', $transferId)
            ->first();
        if (! $refund) {
            return response()->json(['received' => true]);
        }
        if ((int) round((float) ($transfer['transfer_amount'] ?? -1) * 100) !== (int) round((float) $refund->amount * 100)) {
            return response()->json(['message' => 'Transfer event details do not match.'], 422);
        }
        if (filled($refund->gateway_payout_id) && is_string($cashfreeTransferId)
            && ! hash_equals((string) $refund->gateway_payout_id, $cashfreeTransferId)) {
            return response()->json(['message' => 'Transfer event details do not match.'], 422);
        }

        $status = match ($eventName) {
            'TRANSFER_ACKNOWLEDGED' => ($transfer['status'] ?? '') === 'SUCCESS'
                && ($transfer['status_code'] ?? '') === 'COMPLETED' ? 'processed' : 'pending',
            'TRANSFER_FAILED', 'TRANSFER_REJECTED' => 'failed',
            'TRANSFER_REVERSED' => 'reversed',
            default => 'pending',
        };
        $safePayload = array_intersect_key($transfer, array_flip([
            'transfer_id', 'cf_transfer_id', 'status', 'status_code', 'transfer_amount',
            'transfer_mode', 'transfer_utr', 'fundsource_id',
        ]));
        $safePayload['event'] = $eventName;
        if (isset($event['event_time']) && is_string($event['event_time'])) {
            $safePayload['event_time'] = $event['event_time'];
        }
        $updatedRefund = $refunds->updateProviderPayout(
            $refund,
            $status,
            $safePayload,
            is_string($cashfreeTransferId) ? $cashfreeTransferId : $transferId,
        );

        return $this->payoutProcessedResponse($updatedRefund, $refunds);
    }

    public function cashfree(Request $request, CheckoutService $checkout, GatewayService $gateways): JsonResponse
    {
        $provider = PaymentProvider::query()->where('slug', 'cashfree')->firstOrFail();
        $timestamp = (string) $request->header('X-Webhook-Timestamp');
        $signature = (string) $request->header('X-Webhook-Signature');
        $expected = base64_encode(hash_hmac('sha256', $timestamp.$request->getContent(), (string) $provider->secret_key, true));
        if (blank($provider->secret_key) || blank($timestamp) || abs(time() - (int) $timestamp) > 300 || ! hash_equals($expected, $signature)) {
            return response()->json(['message' => 'Invalid signature.'], 400);
        }

        $event = $request->json()->all();
        if (($event['type'] ?? '') !== 'PAYMENT_SUCCESS_WEBHOOK') {
            return response()->json(['received' => true]);
        }
        $order = Order::query()->where('gateway_order_id', $event['data']['order']['order_id'] ?? null)->where('payment_provider_id', $provider->id)->first();
        if (! $order || ! $gateways->cashfreeIsPaid($order)) {
            return response()->json(['message' => 'Payment details do not match.'], 422);
        }
        $this->recordEvent($order, 'cashfree:'.hash('sha256', $request->getContent()), $event);
        $checkout->complete($order, (string) ($event['data']['payment']['cf_payment_id'] ?? $order->gateway_order_id));

        return response()->json(['received' => true]);
    }

    /** @param array<string, mixed> $payload */
    private function recordEvent(Order $order, string $eventId, array $payload): void
    {
        PaymentTransaction::query()->firstOrCreate(['gateway_event_id' => $eventId], [
            'order_id' => $order->id,
            'payment_provider_id' => $order->payment_provider_id,
            'type' => 'webhook',
            'status' => 'verified',
            'amount' => $order->total,
            'currency' => 'INR',
            'gateway_order_id' => $order->gateway_order_id,
            'payload' => $payload,
        ]);
    }

    private function validStripeSignature(Request $request, string $secret): bool
    {
        $parts = [];
        foreach (explode(',', (string) $request->header('Stripe-Signature')) as $piece) {
            [$key, $value] = array_pad(explode('=', $piece, 2), 2, null);
            if ($key && $value) {
                $parts[trim($key)][] = trim($value);
            }
        }
        $timestamp = $parts['t'][0] ?? null;
        if (! ctype_digit((string) $timestamp) || abs(time() - (int) $timestamp) > 300) {
            return false;
        }
        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);
        foreach ($parts['v1'] ?? [] as $signature) {
            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }

    private function payoutProcessedResponse(Refund $refund, RefundService $refunds): JsonResponse
    {
        if ($refund->status !== 'processed') {
            return response()->json(['received' => true]);
        }

        try {
            $refunds->sendCreditNoteIfNeeded($refund);
        } catch (TransportExceptionInterface $exception) {
            Log::error('Processed provider payout credit note email failed.', [
                'refund_id' => $refund->id,
                'error' => $exception->getMessage(),
            ]);

            return response()->json(['message' => 'Payout was processed; credit note email delivery will be retried.'], 503);
        }

        return response()->json(['received' => true]);
    }
}
