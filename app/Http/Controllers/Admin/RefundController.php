<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Refund;
use App\Payments\RefundService;
use App\Support\AdminPagination;
use App\Support\GehnaCoinConversion;
use App\Support\OrderPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RefundController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['none', 'pending', 'partially_refunded', 'refunded'])],
        ]);
        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? '';
        $payoutProviders = PaymentProvider::query()->where('payouts_active', true)->get()
            ->filter(fn (PaymentProvider $provider): bool => $provider->isPayoutReady())
            ->values();

        $query = Order::query()
            ->where('payment_status', 'paid')
            ->with([
                'user:id,name,email,stripe_connect_account_id',
                'paymentProvider:id,name,slug,public_key,secret_key',
                'items:id,order_id,product_name,quantity',
                'returnRequests' => fn ($query) => $query->whereIn('status', ['approved', 'partially_refunded'])->with('items.orderItem'),
                'transactions:id,order_id,payment_provider_id,type,status,gateway_payment_id',
                'refunds' => fn ($query) => $query->with('payoutProvider:id,name,slug')->latest('id'),
            ])
            ->when($status !== '', fn ($query) => $query->where('refund_status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    if (ctype_digit($search)) {
                        $query->where('id', (int) $search);
                    }

                    $query->orWhereHas('user', fn ($query) => $query->whereLike('name', "%{$search}%")->orWhereLike('email', "%{$search}%"));
                });
            });

        $orders = $query->orderByDesc('id')->paginate(AdminPagination::perPage(15))->withQueryString();
        $orders->getCollection()->transform(function (Order $order) use ($payoutProviders): Order {
            $reserved = $order->refunds->filter(fn (Refund $refund): bool => in_array($refund->status, ['processing', 'pending', 'processed'], true)
                || ($refund->method === 'provider_payout' && filled($refund->gateway_transfer_id) && in_array($refund->status, ['failed', 'reversed'], true)))->sum('amount');
            $captured = $order->transactions->first(fn ($transaction): bool => $transaction->type === 'payment'
                && $transaction->status === 'captured'
                && filled($transaction->gateway_payment_id));
            $order->setAttribute('remaining_refundable', max(0, (float) $order->total - (float) $reserved));
            $order->setAttribute('can_razorpay_refund', $order->paymentProvider->slug === 'razorpay'
                && filled($order->paymentProvider->public_key)
                && filled($order->paymentProvider->secret_key)
                && filled($order->gateway_payment_id)
                && $captured
                && hash_equals((string) $order->gateway_payment_id, (string) $captured->gateway_payment_id));
            $order->setAttribute('payout_providers', $payoutProviders->filter(
                fn (PaymentProvider $provider): bool => $provider->slug !== 'stripe' || filled($order->user?->stripe_connect_account_id),
            ));

            return $order;
        });

        $summary = [
            'paid_orders' => Order::query()->where('payment_status', 'paid')->count(),
            'refunded_total' => Order::query()->where('payment_status', 'paid')->sum('refunded_total'),
            'awaiting_count' => Refund::query()->where(function ($query): void {
                $query->whereIn('status', ['processing', 'pending'])
                    ->orWhere(function ($query): void {
                        $query->where('method', 'provider_payout')
                            ->whereNotNull('gateway_transfer_id')
                            ->whereIn('status', ['failed', 'reversed']);
                    });
            })->count(),
        ];

        $coinsPerRupee = GehnaCoinConversion::coinsPerRupee();
        $paisePerCoin = GehnaCoinConversion::paisePerCoin();

        return view('admin.orders.return-and-refund', compact('orders', 'search', 'status', 'summary', 'coinsPerRupee', 'paisePerCoin'));
    }

    public function store(Request $request, Order $order, RefundService $refunds): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'method' => ['required', Rule::in(['razorpay', 'gehna_coins', 'bank_transfer', 'provider_payout'])],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01'],
            'reason' => ['required', 'string', 'max:1000'],
            'return_request_id' => ['nullable', 'integer', 'exists:return_requests,id'],
            'payout_provider_id' => ['required_if:method,provider_payout', 'nullable', 'integer', 'exists:payment_providers,id'],
            'payout_destination_type' => ['nullable', Rule::in(['bank_account', 'vpa'])],
            'beneficiary_name' => ['nullable', 'string', 'max:100'],
            'account_number' => ['nullable', 'string', 'max:18'],
            'ifsc' => ['nullable', 'string', 'max:11'],
            'vpa' => ['nullable', 'string', 'max:255'],
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->except(['account_number', 'vpa']));
        }
        $data = $validator->validated();

        $admin = $this->adminFromRequest($request);
        try {
            $refund = $data['method'] === 'provider_payout'
                ? $refunds->createProviderPayout($order, $admin, (int) $data['payout_provider_id'], (string) $data['amount'], $data['reason'], [
                    'type' => $data['payout_destination_type'] ?? null,
                    'beneficiary_name' => $data['beneficiary_name'] ?? null,
                    'account_number' => $data['account_number'] ?? null,
                    'ifsc' => $data['ifsc'] ?? null,
                    'vpa' => $data['vpa'] ?? null,
                ], isset($data['return_request_id']) ? (int) $data['return_request_id'] : null)
                : $refunds->createRefund($order, $admin, $data['method'], (string) $data['amount'], $data['reason'], isset($data['return_request_id']) ? (int) $data['return_request_id'] : null);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->withInput($request->except(['account_number', 'vpa']));
        }

        $emailWarning = $refund->status === 'processed' ? $this->sendCreditNote($refund, $refunds) : null;

        if ($refund->status === 'failed') {
            return back()->withErrors(['refund' => 'The payment provider rejected the refund. Review the refund record and retry if appropriate.']);
        }
        if ($refund->status === 'processing') {
            return back()->with('warning', 'The payout provider has not confirmed the result yet. The amount remains reserved; use Retry on the refund record to safely check again.');
        }
        if ($refund->status === 'pending') {
            return back()->with('success', $refund->method === 'provider_payout'
                ? 'Provider payout submitted and awaiting final confirmation.'
                : 'Bank / UPI refund recorded as pending. Mark it complete after sending the transfer.');
        }

        return back()->with('success', 'Refund processed successfully.')->with('warning', $emailWarning);
    }

    public function retry(Request $request, Refund $refund, RefundService $refunds): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'payout_destination_type' => ['nullable', Rule::in(['bank_account', 'vpa'])],
            'beneficiary_name' => ['nullable', 'string', 'max:100'],
            'account_number' => ['nullable', 'string', 'max:18'],
            'ifsc' => ['nullable', 'string', 'max:11'],
            'vpa' => ['nullable', 'string', 'max:255'],
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->except(['account_number', 'vpa']));
        }
        $data = $validator->validated();

        try {
            $updatedRefund = $refund->method === 'provider_payout'
                ? $refunds->retryProviderPayout($refund, $data)
                : $refunds->retryRazorpayRefund($refund);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->withInput($request->except(['account_number', 'vpa']));
        }
        $emailWarning = $updatedRefund->status === 'processed' ? $this->sendCreditNote($updatedRefund, $refunds) : null;

        return back()
            ->with($updatedRefund->status === 'failed' ? 'error' : 'success', $this->statusMessage($updatedRefund))
            ->with('warning', $emailWarning);
    }

    public function completeManualTransfer(Request $request, Refund $refund, RefundService $refunds): RedirectResponse
    {
        $updatedRefund = $refunds->completeManualTransfer($refund, $this->adminFromRequest($request));
        $emailWarning = $this->sendCreditNote($updatedRefund, $refunds);

        return back()->with('success', 'Manual refund marked complete.')->with('warning', $emailWarning);
    }

    public function retryCreditNote(Refund $refund, RefundService $refunds): RedirectResponse
    {
        abort_unless($refund->status === 'processed', 422, 'Credit notes can only be sent for completed refunds.');

        $emailWarning = $this->sendCreditNote($refund, $refunds);
        if ($emailWarning) {
            return back()->with('warning', $emailWarning);
        }

        return back()->with('success', 'Credit-note email sent.');
    }

    public function creditNotePdf(Refund $refund, OrderPdf $pdf): Response
    {
        abort_unless($refund->status === 'processed', 422);

        return response($pdf->creditNote($refund), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="credit-note-'.$refund->id.'.pdf"',
        ]);
    }

    private function adminFromRequest(Request $request): Admin
    {
        $admin = $request->user('admin');
        abort_unless($admin instanceof Admin, 403);

        return $admin;
    }

    private function sendCreditNote(Refund $refund, RefundService $refunds): ?string
    {
        try {
            $refunds->sendCreditNoteIfNeeded($refund);
        } catch (TransportExceptionInterface $exception) {
            Log::error('Refund completed but the credit note email could not be sent.', [
                'refund_id' => $refund->id,
                'error' => $exception->getMessage(),
            ]);

            return 'The refund completed, but its credit-note email could not be sent. Use Retry credit-note email on the refund record.';
        }

        return null;
    }

    private function statusMessage(Refund $refund): string
    {
        return match ($refund->status) {
            'processed' => 'Refund payout processed successfully.',
            'pending' => 'The provider payout is pending final confirmation.',
            'failed' => 'The provider rejected the payout. Review the refund record before retrying.',
            'reversed' => 'The provider reported that the payout was reversed. The refund remains available for a safe retry.',
            default => 'The provider has not confirmed the result yet. The refund remains reserved for a safe retry.',
        };
    }
}
