<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Combo;
use App\Models\Product;
use App\Support\AdminPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComboController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:255'], 'status' => ['nullable', Rule::in(['live', 'inactive', 'scheduled', 'expired'])]]);
        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? '';
        $combos = Combo::query()->with('sellableProducts')->search($search)->when($status === 'inactive', fn ($query) => $query->where('is_active', false))->when($status === 'expired', fn ($query) => $query->where('is_active', true)->whereNotNull('expires_at')->where('expires_at', '<', now()))->when($status === 'scheduled', fn ($query) => $query->where('is_active', true)->where('starts_at', '>', now())->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now())))->when($status === 'live', fn ($query) => $query->where('is_active', true)->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now())))->latest()->paginate(AdminPagination::perPage(15))->withQueryString();

        return view('admin.combos.index', compact('combos', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.combos.form', ['combos' => [null], 'products' => $this->availableProducts(), 'categories' => $this->activeCategories()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCombos($request, true);
        DB::transaction(function () use ($validated): void {
            foreach ($validated['combos'] as $data) {
                $productIds = array_values(array_unique($data['product_ids']));
                $products = Product::query()->where('status', 'published')->whereIn('id', $productIds)->get()->keyBy('id');
                abort_if($products->count() !== count($productIds), 422, 'Choose at least two currently active products.');
                $total = $products->sum(fn (Product $product): float => (float) $product->sale_price);
                abort_if($data['discount_type'] === 'fixed' && (float) $data['discount_value'] >= $total, 422, 'Fixed discount must be less than the combined product price.');
                $combo = Combo::create([...$data, 'product_ids' => null, 'slug' => $this->uniqueSlug($data['name']), 'is_active' => (bool) ($data['is_active'] ?? false)]);
                $combo->products()->sync(collect($productIds)->mapWithKeys(fn (int $id, int $position): array => [$id => ['position' => $position]])->all());
            }
        });

        return redirect()->route('admin.combos.index')->with('success', 'Combo offers created successfully.');
    }

    public function edit(Combo $combo): View
    {
        $combo->load('products');

        return view('admin.combos.form', ['combos' => [$combo], 'products' => $this->availableProducts($combo), 'categories' => $this->activeCategories()]);
    }

    public function update(Request $request, Combo $combo): RedirectResponse
    {
        $validated = $this->validateCombos($request, false);
        $data = $validated['combos'][0];
        DB::transaction(function () use ($combo, $data): void {
            $productIds = array_values(array_unique($data['product_ids']));
            $products = Product::query()->where('status', 'published')->whereIn('id', $productIds)->get()->keyBy('id');
            abort_if($products->count() !== count($productIds), 422, 'Choose at least two currently active products.');
            $total = $products->sum(fn (Product $product): float => (float) $product->sale_price);
            abort_if($data['discount_type'] === 'fixed' && (float) $data['discount_value'] >= $total, 422, 'Fixed discount must be less than the combined product price.');
            $combo->update(collect($data)->except('product_ids', 'is_active')->all() + ['slug' => $combo->slug ?: $this->uniqueSlug($data['name']), 'is_active' => (bool) ($data['is_active'] ?? false)]);
            $combo->products()->sync(collect($productIds)->mapWithKeys(fn (int $id, int $position): array => [$id => ['position' => $position]])->all());
        });

        return redirect()->route('admin.combos.index')->with('success', 'Combo offer updated successfully.');
    }

    public function updateStatus(Request $request, Combo $combo): RedirectResponse
    {
        $combo->update($request->validate(['is_active' => ['required', 'boolean']]));

        return back()->with('success', 'Combo offer status updated.');
    }

    public function destroy(Combo $combo): RedirectResponse
    {
        $combo->delete();

        return back()->with('success', 'Combo offer deleted.');
    }

    private function validateCombos(Request $request, bool $multiple): array
    {
        $rules = ['combos' => ['required', 'array', $multiple ? 'min:1' : 'size:1'], 'combos.*.name' => ['required', 'string', 'max:255'], 'combos.*.description' => ['nullable', 'string', 'max:2000'], 'combos.*.product_ids' => ['required', 'array', 'min:2'], 'combos.*.product_ids.*' => ['required', 'integer', 'distinct', 'exists:products,id'], 'combos.*.discount_type' => ['required', Rule::in(['percent', 'fixed'])], 'combos.*.discount_value' => ['required', 'numeric', 'gt:0'], 'combos.*.starts_at' => ['nullable', 'date'], 'combos.*.expires_at' => ['nullable', 'date'], 'combos.*.is_active' => ['nullable', 'boolean']];
        foreach ($request->input('combos', []) as $index => $data) {
            if (filled($data['starts_at'] ?? null)) {
                $rules["combos.{$index}.expires_at"][] = 'after_or_equal:combos.'.$index.'.starts_at';
            }
            if (($data['discount_type'] ?? '') === 'percent') {
                $rules["combos.{$index}.discount_value"][] = 'max:100';
            }
        }

        return $request->validate($rules);
    }

    private function availableProducts(?Combo $combo = null)
    {
        $selected = $combo?->products->pluck('id')->all() ?? [];

        return Product::query()->where(function ($query) use ($selected): void {
            $query->where('status', 'published')->orWhereIn('id', $selected);
        })->with('categoryRecord:id,name')->orderBy('name')->get(['id', 'name', 'sku', 'sale_price', 'primary_image', 'category_id', 'category']);
    }

    private function activeCategories()
    {
        return Category::query()->where('status', 'published')->orderBy('name')->get(['id', 'name']);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'combo';
        $slug = $base;
        $suffix = 2;
        while (Combo::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
