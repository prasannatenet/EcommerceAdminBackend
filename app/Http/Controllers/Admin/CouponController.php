<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CouponController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'expired', 'scheduled'])],
            'type' => ['nullable', Rule::in(['percent', 'fixed', 'buy_get', 'gehna_coins'])],
        ]);
        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? '';
        $type = $filters['type'] ?? '';

        $query = DB::table('coupons')
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('code', 'like', "%{$search}%")->orWhere('title', 'like', "%{$search}%")))
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true)->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now())))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($status === 'expired', fn ($query) => $query->whereNotNull('expires_at')->where('expires_at', '<', now()))
            ->when($status === 'scheduled', fn ($query) => $query->where('is_active', true)->where('starts_at', '>', now())->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now())));

        $coupons = $query->orderByDesc('id')->paginate(AdminPagination::perPage(10))->withQueryString();
        $totalCoupons = DB::table('coupons')->count();
        $activeCoupons = DB::table('coupons')->where('is_active', true)->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now()))->count();
        $expiredCoupons = DB::table('coupons')->whereNotNull('expires_at')->where('expires_at', '<', now())->count();

        return view('admin.coupons.index', compact('coupons', 'search', 'status', 'type', 'totalCoupons', 'activeCoupons', 'expiredCoupons'));
    }

    public function create(): View
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('coupons', 'code')],
            'type' => ['required', Rule::in(['percent', 'fixed', 'buy_get', 'gehna_coins'])],
            'amount' => ['nullable', 'numeric', 'min:0', Rule::requiredIf(in_array($request->input('type'), ['percent', 'fixed'], true)), Rule::when($request->input('type') === 'percent', ['max:100'])],
            'buy_quantity' => ['nullable', 'integer', 'min:1', Rule::requiredIf($request->input('type') === 'buy_get')],
            'get_quantity' => ['nullable', 'integer', 'min:1', Rule::requiredIf($request->input('type') === 'buy_get')],
            'reward_coins' => ['nullable', 'integer', 'min:1', Rule::requiredIf($request->input('type') === 'gehna_coins')],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $type = $validated['type'];
        DB::table('coupons')->insert([
            'title' => trim($validated['title']),
            'code' => strtoupper(trim($validated['code'])),
            'type' => $type,
            'amount' => in_array($type, ['percent', 'fixed'], true) ? $validated['amount'] : null,
            'buy_quantity' => $type === 'buy_get' ? $validated['buy_quantity'] : null,
            'get_quantity' => $type === 'buy_get' ? $validated['get_quantity'] : null,
            'reward_coins' => $type === 'gehna_coins' ? $validated['reward_coins'] : null,
            'max_uses' => $validated['max_uses'] ?? null,
            'used_count' => 0,
            'min_order_amount' => $validated['min_order_amount'] ?? null,
            'starts_at' => $validated['starts_at'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function updateStatus(Request $request, int $coupon): RedirectResponse
    {
        $validated = $request->validate(['is_active' => ['required', 'boolean']]);
        DB::table('coupons')->where('id', $coupon)->update([
            'is_active' => $validated['is_active'],
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon status updated.');
    }

    public function destroy(int $coupon): RedirectResponse
    {
        DB::table('coupons')->where('id', $coupon)->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted successfully.');
    }

    public function export(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Title', 'Code', 'Type', 'Amount', 'Minimum order', 'Uses', 'Maximum uses', 'Starts at', 'Expires at', 'Active']);

            DB::table('coupons')->orderBy('id')->cursor()->each(function (object $coupon) use ($output): void {
                fputcsv($output, [$coupon->id, $coupon->title, $coupon->code, $coupon->type, $coupon->amount, $coupon->min_order_amount, $coupon->used_count, $coupon->max_uses, $coupon->starts_at, $coupon->expires_at, $coupon->is_active ? 'Yes' : 'No']);
            });

            fclose($output);
        }, 'coupons.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
