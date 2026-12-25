<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPartner;
use App\Models\Order;
use App\Payments\OrderService;
use App\Support\AdminPagination;
use App\Support\OrderPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'requires_attention'])],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'payment_status' => ['nullable', Rule::in(['pending', 'initiated', 'paid', 'failed'])],
            'refund_status' => ['nullable', Rule::in(['none', 'pending', 'partially_refunded', 'refunded'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $orders = Order::query()
            ->with(['user:id,name,email', 'paymentProvider:id,name,slug'])
            ->withCount('shipments')
            ->when(filled($filters['q'] ?? null), function ($query) use ($filters): void {
                $search = trim($filters['q']);
                $query->where(function ($query) use ($search): void {
                    if (ctype_digit($search)) {
                        $query->orWhere('id', (int) $search);
                    }
                    $query->orWhereLike('customer_name', "%{$search}%")
                        ->orWhereLike('customer_email', "%{$search}%");
                });
            })
            ->when(filled($filters['status'] ?? null), fn ($query) => $query->where('status', $filters['status']))
            ->when(filled($filters['payment_method'] ?? null), fn ($query) => $query->whereHas('paymentProvider', fn ($provider) => $provider->where('slug', $filters['payment_method'])))
            ->when(filled($filters['payment_status'] ?? null), fn ($query) => $query->where('payment_status', $filters['payment_status']))
            ->when(filled($filters['refund_status'] ?? null), fn ($query) => $query->where('refund_status', $filters['refund_status']))
            ->when(filled($filters['from'] ?? null), fn ($query) => $query->whereDate('created_at', '>=', $filters['from']))
            ->when(filled($filters['to'] ?? null), fn ($query) => $query->whereDate('created_at', '<=', $filters['to']))
            ->orderByDesc('id')
            ->paginate(AdminPagination::perPage(15))
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'filters'));
    }

    public function show(Order $order): View
    {
        $deliveryPartners = DeliveryPartner::query()->where('is_active', true)->orderBy('name')->get(['name']);
        $order->load(['items', 'user', 'paymentProvider', 'transactions.paymentProvider', 'refunds', 'shipments.events', 'returnRequests.items.orderItem']);

        return view('admin.orders.show', compact('order', 'deliveryPartners'));
    }

    public function invoice(Order $order, OrderPdf $pdf): Response
    {
        return response($pdf->invoice($order), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="invoice-'.$order->id.'.pdf"',
        ]);
    }

    public function updateStatus(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'processing', 'shipped', 'delivered', 'cancelled'])],
            'reason' => ['nullable', 'required_if:status,cancelled', 'string', 'max:1000'],
        ]);
        $orders->changeStatus($order, $data['status'], $data['reason'] ?? null);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order status updated.');
    }

    public function updatePayment(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $data = $request->validate(['payment_status' => ['required', Rule::in(['pending', 'initiated', 'paid', 'failed'])]]);
        $orders->changePaymentStatus($order, $data['payment_status']);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Payment status updated.');
    }
}
