<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductAttributeRequest;
use App\Models\ProductAttribute;
use App\Support\AdminPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductAttributeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $variant = $request->string('variant')->trim()->toString();
        $dateRange = $request->string('date')->trim()->toString();
        $items = ProductAttribute::query()
            ->with('creator')
            ->withCount('products')
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->when($variant !== '', fn ($query) => $query->where('name', $variant))
            ->when($request->query('creator') === 'admin', fn ($query) => $query->whereNotNull('created_by'))
            ->when(in_array($dateRange, ['7', '30', '365'], true), fn ($query) => $query->where('created_at', '>=', now()->subDays((int) $dateRange)))
            ->orderBy('name')
            ->paginate(AdminPagination::perPage(10))
            ->withQueryString();
        $variants = ProductAttribute::query()->orderBy('name')->pluck('name');

        return view('admin.catalog-metadata.index', [
            'items' => $items,
            'search' => $search,
            'title' => 'Attributes List',
            'type' => 'attributes',
            'dateRange' => $dateRange,
            'variants' => $variants,
        ]);
    }

    public function create(): View
    {
        return view('admin.attributes.form', ['attribute' => new ProductAttribute, 'isEditing' => false]);
    }

    public function store(StoreProductAttributeRequest $request): RedirectResponse
    {
        $values = $this->normalizedOptions($request->validated('options'));
        ProductAttribute::query()->create([
            ...$request->safe()->except('options'),
            'options' => $values,
            'created_by' => auth('admin')->id(),
        ]);

        return redirect()->route('admin.attributes.index')->with('success', 'Attribute created successfully.');
    }

    public function edit(ProductAttribute $attribute): View
    {
        return view('admin.attributes.form', ['attribute' => $attribute, 'isEditing' => true]);
    }

    public function update(StoreProductAttributeRequest $request, ProductAttribute $attribute): RedirectResponse
    {
        $options = $this->normalizedOptions($request->validated('options'));
        $usedOptions = $attribute->products()->whereNotNull('variant_value')->distinct()->pluck('variant_value')->all();
        $removedOptions = array_filter($usedOptions, fn (string $value): bool => ! in_array($value, $options, true));

        if ($removedOptions !== []) {
            return back()->withInput()->withErrors([
                'options' => 'Values already used by products cannot be removed: '.implode(', ', $removedOptions).'.',
            ]);
        }

        $previousName = $attribute->name;
        DB::transaction(function () use ($request, $attribute, $options, $previousName): void {
            $attribute->update([
                ...$request->safe()->except('options'),
                'options' => $options,
            ]);

            if ($previousName !== $attribute->name) {
                $attribute->products()->update(['variant_option' => $attribute->name]);
            }
        });

        return redirect()->route('admin.attributes.index')->with('success', 'Attribute updated successfully.');
    }

    public function destroy(ProductAttribute $attribute): RedirectResponse
    {
        if ($attribute->products()->exists()) {
            return back()->with('error', 'This attribute is used by products. Remove it from those products before deleting it.');
        }

        $attribute->delete();

        return redirect()->route('admin.attributes.index')->with('success', 'Attribute deleted successfully.');
    }

    /** @param array<int, string> $options
     * @return array<int, string>
     */
    private function normalizedOptions(array $options): array
    {
        return collect($options)
            ->map(fn (string $option): string => trim($option))
            ->filter()
            ->unique(fn (string $option): string => Str::lower($option))
            ->values()
            ->all();
    }
}
