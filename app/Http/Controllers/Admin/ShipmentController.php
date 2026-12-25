<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Payments\CourierGateway;
use App\Payments\OrderService;
use App\Support\AdminPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['pending', 'booked', 'in_transit', 'delivered', 'cancelled'])],
        ]);
        $shipments = Shipment::query()->with('order')->latest()
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(function ($query) use ($term): void {
                $query->where('tracking_number', 'like', '%'.$term.'%')
                    ->orWhere('awb', 'like', '%'.$term.'%')
                    ->orWhere('partner', 'like', '%'.$term.'%');
                if (ctype_digit($term)) {
                    $query->orWhere('order_id', (int) $term);
                }
            }))
            ->paginate(AdminPagination::perPage(15))->withQueryString();

        return view('admin.shipments.index', compact('shipments', 'filters'));
    }

    public function store(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        if (! in_array($order->status, ['processing', 'shipped'], true)) {
            throw ValidationException::withMessages(['order' => 'Move the order to processing before booking a shipment.']);
        }
        if (app()->bound(CourierGateway::class) && app(CourierGateway::class)->isConfigured()) {
            $orders->bookCourierIfConfigured($order);

            return redirect()->route('admin.orders.show', $order)->with('success', 'Courier shipment booked.');
        } else {
            $data = $request->validate([
                'partner' => ['required', 'string', 'max:255'],
                'tracking_number' => ['nullable', 'string', 'max:255'],
                'tracking_url' => ['nullable', 'url', 'max:2048'],
                'status' => ['required', Rule::in(['pending', 'booked', 'in_transit', 'delivered'])],
                'awb' => ['nullable', 'string', 'max:255'],
                'provider_shipment_id' => ['nullable', 'string', 'max:255'],
                'label_url' => ['nullable', 'url', 'max:2048'],
            ]);
            $description = 'Shipment created manually';
        }
        $data = validator($data, [
            'partner' => ['required', 'string', 'max:255'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
            'tracking_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['required', Rule::in(['pending', 'booked', 'in_transit', 'delivered'])],
            'awb' => ['nullable', 'string', 'max:255'],
            'provider_shipment_id' => ['nullable', 'string', 'max:255'],
            'label_url' => ['nullable', 'url', 'max:2048'],
        ])->validate();
        $shipment = $order->shipments()->create($data);
        $shipment->events()->create(['status' => $shipment->status, 'description' => $description, 'occurred_at' => now()]);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Shipment added.');
    }

    public function update(Request $request, Order $order, Shipment $shipment): RedirectResponse
    {
        abort_unless($shipment->order_id === $order->id, 404);
        if ($order->status === 'cancelled') {
            throw ValidationException::withMessages(['order' => 'Cancelled orders cannot be shipped.']);
        }
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'booked', 'in_transit', 'delivered', 'cancelled'])],
            'tracking_number' => ['nullable', 'string', 'max:255'],
            'tracking_url' => ['nullable', 'url', 'max:2048'],
            'awb' => ['nullable', 'string', 'max:255'],
            'label_url' => ['nullable', 'url', 'max:2048'],
        ]);
        $oldStatus = $shipment->status;
        $shipment->update($data);
        if ($oldStatus !== $shipment->status) {
            $shipment->events()->create(['status' => $shipment->status, 'description' => 'Status updated manually', 'occurred_at' => now()]);
        }

        return redirect()->route('admin.orders.show', $order)->with('success', 'Shipment updated.');
    }

    public function sync(Order $order, Shipment $shipment): RedirectResponse
    {
        abort_unless($shipment->order_id === $order->id, 404);
        if (! $shipment->provider_shipment_id || ! app()->bound(CourierGateway::class) || ! app(CourierGateway::class)->isConfigured()) {
            throw ValidationException::withMessages(['shipment' => 'Courier tracking sync is not configured.']);
        }
        $data = validator(app(CourierGateway::class)->sync($shipment), [
            'status' => ['required', Rule::in(['pending', 'booked', 'in_transit', 'delivered', 'cancelled'])],
            'tracking_number' => ['nullable', 'string', 'max:255'],
            'tracking_url' => ['nullable', 'url', 'max:2048'],
            'awb' => ['nullable', 'string', 'max:255'],
            'label_url' => ['nullable', 'url', 'max:2048'],
        ])->validate();
        $previousStatus = $shipment->status;
        $shipment->update($data);
        if ($previousStatus !== $shipment->status) {
            $shipment->events()->create(['status' => $shipment->status, 'description' => 'Status synced from courier', 'occurred_at' => now()]);
        }

        return redirect()->route('admin.orders.show', $order)->with('success', 'Courier tracking synced.');
    }
}
