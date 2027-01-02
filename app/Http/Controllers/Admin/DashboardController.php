<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $adminId = $request->user('admin')?->getAuthIdentifier();
        $photoPath = $adminId
            ? Setting::query()->where('scope', 'admin:'.$adminId)->where('key', 'photo_path')->value('value')
            : null;

        $paidOrders = Order::query()->where('payment_status', 'paid');
        $orderStatuses = Order::query()->placed()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $shipmentStatuses = Shipment::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $monthlyRevenue = collect(range(11, 0))->mapWithKeys(function (int $monthsAgo): array {
            $month = now()->subMonths($monthsAgo);

            return [$month->format('Y-m') => ['label' => $month->format('M y'), 'amount' => 0.0]];
        });
        foreach ((clone $paidOrders)->select(['total', 'refunded_total', 'paid_at'])->cursor() as $order) {
            $netTotal = max(0, (float) $order->total - (float) $order->refunded_total);

            if ($order->paid_at && Carbon::parse($order->paid_at)->greaterThanOrEqualTo(now()->startOfMonth()->subMonths(11))) {
                $monthKey = $order->paid_at->format('Y-m');

                if ($monthlyRevenue->has($monthKey)) {
                    $month = $monthlyRevenue->get($monthKey);
                    $month['amount'] += $netTotal;
                    $monthlyRevenue->put($monthKey, $month);
                }
            }
        }

        $topProducts = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->selectRaw('order_items.product_id, order_items.product_name, SUM(order_items.quantity) as units_sold, SUM(order_items.line_total) as sales_total')
            ->groupBy('order_items.product_id', 'order_items.product_name')
            ->orderByDesc('sales_total')
            ->limit(4)
            ->get();
        $topProductSales = (float) $topProducts->sum('sales_total');

        $categoryColors = ['#2cd9c5', '#2d99ff', '#ffef5a', '#e02d69', '#ff6c40', '#826af9', '#00aaec'];
        $categoryCards = Category::query()->withCount('products')->orderBy('name')->get()
            ->values()
            ->map(fn (Category $category, int $index): array => [
                'label' => $category->name,
                'count' => $category->products_count,
                'color' => $categoryColors[$index % count($categoryColors)],
            ]);
        $uncategorizedCount = Product::query()->whereNull('category_id')->count();

        if ($uncategorizedCount > 0) {
            $categoryCards->push(['label' => 'Uncategorized', 'count' => $uncategorizedCount, 'color' => '#637381']);
        }
        $fulfillmentCards = [
            ['label' => 'Shipped orders', 'count' => (int) ($orderStatuses['shipped'] ?? 0), 'color' => '#2d99ff'],
            ['label' => 'Delivered', 'count' => (int) ($orderStatuses['delivered'] ?? 0), 'color' => '#00a76f'],
            ['label' => 'Pending shipments', 'count' => (int) ($shipmentStatuses['pending'] ?? 0), 'color' => '#ffab00'],
            ['label' => 'Orders needing attention', 'count' => (int) ($orderStatuses['requires_attention'] ?? 0), 'color' => '#ff6c40'],
            ['label' => 'Cancelled', 'count' => (int) ($orderStatuses['cancelled'] ?? 0), 'color' => '#e02d69'],
        ];

        return view('admin.dashboard', [
            'adminPhotoUrl' => filled($photoPath) ? asset('storage/'.$photoPath) : null,
            'totalSales' => (float) (clone $paidOrders)->sum('total') - (float) (clone $paidOrders)->sum('refunded_total'),
            'totalOrders' => Order::query()->placed()->count(),
            'totalCustomers' => User::query()->count(),
            'totalProducts' => Product::query()->count(),
            'pendingOrders' => Order::query()->placed()->where('status', 'pending')->count(),
            'paidOrders' => (clone $paidOrders)->count(),
            'lowStockCount' => Product::query()->where('manage_stock', true)->whereBetween('stock_quantity', [1, 10])->count(),
            'outOfStockCount' => Product::query()->where('manage_stock', true)->where('stock_quantity', 0)->count(),
            'recentOrders' => Order::query()->placed()->latest()->limit(8)->get(),
            'stockProducts' => Product::query()->where('manage_stock', true)->where('stock_quantity', '<=', 10)->orderBy('stock_quantity')->limit(8)->get(),
            'categoryCards' => $categoryCards,
            'fulfillmentCards' => $fulfillmentCards,
            'topProducts' => $topProducts,
            'topProductSales' => $topProductSales,
            'monthlyRevenue' => $monthlyRevenue->values(),
        ]);
    }
}
