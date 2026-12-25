<?php

namespace App\Http\Controllers;

use App\Mail\ReturnRequestReceived;
use App\Models\Order;
use App\Models\ReturnRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomerReturnController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.order_item_id' => ['required', 'integer', 'distinct', 'exists:order_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:0'],
            'reason' => ['required', 'string', 'max:1000'],
            'payout_method' => ['required', Rule::in(['bank', 'upi', 'gehna_coins'])],
            'beneficiary_name' => ['required_if:payout_method,bank', 'nullable', 'string', 'max:100'],
            'account_number' => ['required_if:payout_method,bank', 'nullable', 'string', 'max:30'],
            'ifsc' => ['required_if:payout_method,bank', 'nullable', 'string', 'max:11'],
            'vpa' => ['required_if:payout_method,upi', 'nullable', 'string', 'max:255'],
        ]);
        $data['items'] = array_values(array_filter($data['items'], fn (array $item): bool => $item['quantity'] > 0));
        if ($data['items'] === []) {
            throw ValidationException::withMessages(['items' => 'Choose at least one item to return.']);
        }

        $returnRequest = DB::transaction(function () use ($order, $data): ReturnRequest {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            if ($locked->status !== 'delivered' || $locked->refund_status === 'refunded') {
                throw ValidationException::withMessages(['order' => 'This order is not eligible for a return request.']);
            }
            $orderedItems = $locked->items()->with('product')->get()->keyBy('id');
            foreach ($data['items'] as $requestedItem) {
                $item = $orderedItems->get($requestedItem['order_item_id']);
                if (! $item) {
                    throw ValidationException::withMessages(['items' => 'Every returned item must belong to this order.']);
                }
                $product = $item->product;
                if ($product && $product->return_days !== null && (int) $product->return_days === 0) {
                    throw ValidationException::withMessages(['items' => $product->name.' is not returnable.']);
                }
                if ($product?->return_days && $locked->delivered_at?->addDays($product->return_days)->isPast()) {
                    throw ValidationException::withMessages(['items' => 'The return window has closed for '.$product->name.'.']);
                }
                $alreadyRequested = DB::table('return_request_items')
                    ->join('return_requests', 'return_requests.id', '=', 'return_request_items.return_request_id')
                    ->where('return_requests.order_id', $locked->id)
                    ->where('return_request_items.order_item_id', $item->id)
                    ->where('return_requests.status', '!=', 'rejected')
                    ->sum('return_request_items.quantity');
                if ($item->quantity < $requestedItem['quantity'] + $alreadyRequested) {
                    throw ValidationException::withMessages(['items' => 'Return quantity exceeds the available quantity for '.$item->product_name.'.']);
                }
            }

            $details = match ($data['payout_method']) {
                'bank' => array_intersect_key($data, array_flip(['beneficiary_name', 'account_number', 'ifsc'])),
                'upi' => ['vpa' => $data['vpa']],
                default => null,
            };
            $returnRequest = ReturnRequest::query()->create([
                'order_id' => $locked->id,
                'user_id' => $locked->user_id,
                'status' => 'requested',
                'reason' => trim($data['reason']),
                'payout_method' => $data['payout_method'],
                'payout_details' => $details,
            ]);
            $returnRequest->items()->createMany($data['items']);

            return $returnRequest;
        });
        Mail::to($order->customer_email)->queue((new ReturnRequestReceived($returnRequest))->afterCommit());

        return redirect()->route('customer.checkout.order', $order)->with('success', 'Return request submitted for review.');
    }
}
