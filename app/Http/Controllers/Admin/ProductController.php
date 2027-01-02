<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductReview;
use App\Models\Tag;
use App\Support\AdminPagination;
use App\Support\ProductDescriptionHtml;
use App\Support\WebpImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    private const LOW_STOCK_THRESHOLD = 10;

    public function __invoke(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->query('status');
        $type = $request->query('type');
        $category = $request->query('category');
        $brand = $request->query('brand');
        $tag = $request->query('tag');
        $hasFilters = $search !== '' || in_array($status, ['published', 'draft', 'pending'], true)
            || in_array($type, ['simple', 'variable'], true) || filter_var($category, FILTER_VALIDATE_INT)
            || (is_string($brand) && $brand !== '') || (is_string($tag) && $tag !== '');

        $productQuery = Product::query()
            ->with('categoryRecord:id,name')
            ->search($search)
            ->when(in_array($status, ['published', 'draft', 'pending'], true), fn ($query) => $query->where('status', $status))
            ->when(in_array($type, ['simple', 'variable'], true), fn ($query) => $query->where('product_type', $type))
            ->when(filter_var($category, FILTER_VALIDATE_INT), fn ($query) => $query->where('category_id', $category))
            ->when(is_string($brand) && $brand !== '', fn ($query) => $query->where('brand', $brand))
            ->when(is_string($tag) && $tag !== '', fn ($query) => $query->whereJsonContains('tags', $tag));

        $products = $productQuery->latest()
            ->paginate($hasFilters ? max(1, (clone $productQuery)->count()) : AdminPagination::perPage(10), ['*'], 'page', $hasFilters ? 1 : null)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get(['id', 'name']);
        $brands = Product::query()->whereNotNull('brand')->where('brand', '!=', '')->distinct()->orderBy('brand')->pluck('brand');
        $tags = Product::query()->whereNotNull('tags')->get(['tags'])->pluck('tags')->flatten()->filter()->unique()->sort()->values();

        return view('admin.products.index', compact('products', 'search', 'status', 'type', 'category', 'brand', 'tag', 'categories', 'brands', 'tags'));
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product,
            'isEditing' => false,
            'excludedVariantKeys' => [],
            'categories' => Category::query()->with('parent.parent')->orderBy('name')->get(),
            'brands' => Brand::query()->orderBy('name')->get(),
            'productAttributes' => $this->catalogAttributes(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'recommendationProducts' => $this->recommendationProducts(),
        ]);
    }

    public function show(Product $product): View
    {
        return view('admin.products.show', compact('product'));
    }

    public function updateStatus(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['published', 'draft', 'pending'])],
        ]);

        $product->update(['status' => $validated['status']]);

        return redirect()->route('admin.products.index')->with('success', 'Product status updated successfully.');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = Product::create($this->productAttributes($request));
        $this->syncProductTags($product, $request->validated('tag_ids', []));

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load('catalogTags');
        $possibleVariants = $this->buildVariantCombinations($product->variant_groups ?? []);
        $savedVariantKeys = collect($product->variants ?? [])
            ->filter(fn (array $variant): bool => isset($variant['attributes']))
            ->map(fn (array $variant): string => $this->variantKey($variant));
        $excludedVariantKeys = collect($possibleVariants)
            ->map(fn (array $variant): string => $this->variantKey($variant))
            ->reject(fn (string $variantKey): bool => $savedVariantKeys->contains($variantKey))
            ->values()
            ->all();

        return view('admin.products.create', [
            'product' => $product,
            'isEditing' => true,
            'excludedVariantKeys' => $excludedVariantKeys,
            'categories' => Category::query()
                ->with('parent.parent')
                ->orderBy('name')
                ->get(),
            'brands' => Brand::query()->orWhereKey($product->brand_id)->orderBy('name')->get(),
            'productAttributes' => $this->catalogAttributes($product->product_attribute_id),
            'tags' => Tag::query()
                ->orWhereIn('id', $product->catalogTags->modelKeys())
                ->orderBy('name')
                ->get(),
            'recommendationProducts' => $this->recommendationProducts($product),
        ]);
    }

    /** @return Collection<int, object> */
    private function recommendationProducts(?Product $product = null): Collection
    {
        return Product::query()
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->when($product !== null, fn ($query) => $query->where('products.id', '!=', $product->id))
            ->orderBy('products.name')
            ->get(['products.id', 'products.name', 'products.category_id', 'products.sale_price', 'categories.name as category_name']);
    }

    /** @return Collection<int, object> */
    private function catalogAttributes(?int $selectedAttributeId = null): Collection
    {
        if (Schema::hasTable('attributes')
            && Schema::hasTable('attribute_values')) {
            return DB::table('attributes')
                ->where(function ($query) use ($selectedAttributeId): void {
                    $query->where('is_active', true);
                    if ($selectedAttributeId !== null) {
                        $query->orWhere('id', $selectedAttributeId);
                    }
                })
                ->orderBy('name')
                ->get()
                ->map(function (object $attribute): object {
                    $attribute->options = DB::table('attribute_values')
                        ->where('attribute_id', $attribute->id)
                        ->where('is_active', true)
                        ->orderBy('position')
                        ->pluck('value')
                        ->flatMap(fn (string $value): array => array_map('trim', explode(',', $value)))
                        ->filter()
                        ->values()
                        ->all();
                    $attribute->status = 'published';

                    return $attribute;
                });
        }

        return ProductAttribute::query()
            ->when($selectedAttributeId !== null, fn ($query) => $query->orWhereKey($selectedAttributeId))
            ->orderBy('name')
            ->get();
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $previousSeoSlug = $product->seo_slug;
        $previousPublicSlug = $product->publicSlug();
        $previousPrimaryImage = $product->primary_image;
        $previousVideos = $product->videos ?? [];
        $previousSocialImages = [$product->og_image, $product->twitter_image];
        $product->update($this->productAttributes($request, $product));
        if ($previousPublicSlug !== $product->publicSlug()) {
            DB::table('product_seo_slug_redirects')->updateOrInsert(
                ['slug' => $previousPublicSlug],
                ['product_id' => $product->id, 'updated_at' => now(), 'created_at' => now()],
            );
        }
        if ($previousSeoSlug && $previousSeoSlug !== $product->seo_slug) {
            DB::table('product_seo_slug_redirects')->updateOrInsert(
                ['slug' => $previousSeoSlug],
                ['product_id' => $product->id, 'updated_at' => now(), 'created_at' => now()],
            );
        }
        if ($product->seo_slug) {
            DB::table('product_seo_slug_redirects')->where('product_id', $product->id)->where('slug', $product->seo_slug)->delete();
        }
        $this->syncProductTags($product, $request->validated('tag_ids', []));

        $removedMedia = array_filter([
            $previousPrimaryImage !== $product->primary_image ? $previousPrimaryImage : null,
            ...array_diff($previousVideos, $product->videos ?? []),
            ...array_diff($previousSocialImages, [$product->og_image, $product->twitter_image]),
        ]);
        Storage::disk('public')->delete($removedMedia);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $paths = array_filter(array_merge(
            [$product->primary_image],
            $product->additional_images ?? [],
            $product->videos ?? [],
            [$product->og_image, $product->twitter_image],
        ));

        $product->delete();
        Storage::disk('public')->delete($paths);

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function productAttributes(StoreProductRequest $request, ?Product $product = null): array
    {
        $attributes = $request->validated();
        if ($request->has('not_returnable') || array_key_exists('return_days', $attributes)) {
            $attributes['return_days'] = $request->boolean('not_returnable') ? 0 : ($attributes['return_days'] ?? null);
        }
        if ($request->has('not_exchangeable') || array_key_exists('exchange_days', $attributes)) {
            $attributes['exchange_days'] = $request->boolean('not_exchangeable') ? 0 : ($attributes['exchange_days'] ?? null);
        }
        unset($attributes['not_returnable'], $attributes['not_exchangeable']);
        if (array_key_exists('description', $attributes)) {
            $attributes['description'] = ProductDescriptionHtml::clean($attributes['description']);
        }
        $primaryImage = $attributes['primary_image'] ?? null;
        $additionalImages = $attributes['additional_images'] ?? [];
        $productVideo = $attributes['product_video'] ?? null;
        $ogImage = $attributes['og_image'] ?? null;
        $twitterImage = $attributes['twitter_image'] ?? null;
        unset($attributes['og_image'], $attributes['twitter_image']);
        foreach (['og_image' => $ogImage, 'twitter_image' => $twitterImage] as $field => $image) {
            if ($image instanceof UploadedFile) {
                $attributes[$field] = $this->storeUpload($image, 'products/seo');
            }
        }
        $tagIds = collect($attributes['tag_ids'] ?? [])->map(fn (int|string $tagId): int => (int) $tagId)->all();
        $categoryIdProvided = array_key_exists('category_id', $attributes);
        $categoryId = $attributes['category_id'] ?? null;
        $brandIdProvided = array_key_exists('brand_id', $attributes);
        $brandId = $attributes['brand_id'] ?? null;
        $productAttributeId = $attributes['product_attribute_id'] ?? null;
        $variantGroups = $attributes['variant_groups'] ?? [];
        $excludedVariantKeys = $attributes['excluded_variant_keys'] ?? [];
        $variants = $attributes['variants'] ?? [];
        unset($attributes['primary_image'], $attributes['additional_images'], $attributes['product_video'], $attributes['category_id'], $attributes['tag_ids'], $attributes['variant_groups'], $attributes['excluded_variant_keys']);
        $attributes['variants'] = $variants;
        $attributes['tags'] = Tag::query()->whereIn('id', $tagIds)->orderBy('name')->pluck('name')->all();

        if (($attributes['product_type'] ?? null) === 'variable' && $variantGroups !== []) {
            $attributes['variant_groups'] = $this->normalizeVariantGroups($variantGroups);
            $attributes['variants'] = array_values(array_filter(
                $this->buildVariantCombinations($variantGroups),
                fn (array $variant): bool => ! in_array($this->variantKey($variant), $excludedVariantKeys, true),
            ));
            $firstGroup = $variantGroups[0];
            $productAttribute = ProductAttribute::findOrFail($firstGroup['attribute_id']);
            $attributes['product_attribute_id'] = $productAttribute->id;
            $attributes['variant_option'] = $productAttribute->name;
            $attributes['variant_value'] = $firstGroup['values'][0];
        } elseif (($attributes['product_type'] ?? null) === 'variable' && $productAttributeId !== null) {
            $productAttribute = ProductAttribute::findOrFail($productAttributeId);
            $attributes['product_attribute_id'] = $productAttribute->id;
            $attributes['variant_option'] = $productAttribute->name;
            $attributes['variant_groups'] = [];
        } else {
            $attributes['product_attribute_id'] = null;
            $attributes['variant_option'] = null;
            $attributes['variant_value'] = null;
            $attributes['variant_groups'] = [];
        }

        if ($categoryIdProvided) {
            $category = $categoryId === null ? null : Category::findOrFail($categoryId);
            $attributes['category_id'] = $category?->id;
            $attributes['category'] = $category?->name;
        } elseif ($product === null) {
            $attributes['category_id'] = null;
        }

        if ($brandIdProvided) {
            $brand = $brandId === null ? null : Brand::findOrFail($brandId);
            $attributes['brand_id'] = $brand?->id;
            $attributes['brand'] = $brand?->name;
        } elseif ($product === null) {
            $attributes['brand_id'] = null;
            $attributes['brand'] = null;
        }

        if (count($product?->additional_images ?? []) + count($additionalImages) > 4) {
            throw ValidationException::withMessages([
                'additional_images' => 'A product can have no more than four additional images.',
            ]);
        }

        if ($primaryImage instanceof UploadedFile) {
            $attributes['primary_image'] = $this->storeUpload($primaryImage, 'products/images');
        } elseif ($product !== null) {
            $attributes['primary_image'] = $product->primary_image;
        }

        $attributes['additional_images'] = array_merge(
            $product?->additional_images ?? [],
            array_map(fn (UploadedFile $file): string => $this->storeUpload($file, 'products/images'), $additionalImages),
        );
        $attributes['videos'] = $productVideo instanceof UploadedFile
            ? [$this->storeUpload($productVideo, 'products/videos')]
            : ($product?->videos ?? []);
        $attributes['manage_stock'] = $request->boolean('manage_stock');
        $attributes['stock_quantity'] = $attributes['stock_quantity'] ?? $product?->stock_quantity ?? 0;
        $attributes['discount_value'] = $attributes['discount_type'] === 'none'
            ? 0
            : (float) ($attributes['discount_value'] ?? 0);

        $regularPrice = (float) $attributes['regular_price'];
        $discountValue = (float) $attributes['discount_value'];
        $attributes['sale_price'] = match ($attributes['discount_type']) {
            'percentage' => round($regularPrice * (1 - min($discountValue, 100) / 100), 2),
            'fixed' => round(max(0, $regularPrice - $discountValue), 2),
            default => round($regularPrice, 2),
        };

        return $attributes;
    }

    /**
     * @param  array<int, array{attribute_id: int|string, values: array<int, string>}>  $variantGroups
     * @return array<int, array{attributes: array<int, array{attribute_id: int, option: string, value: string}>, label: string}>
     */
    private function buildVariantCombinations(array $variantGroups): array
    {
        if ($variantGroups === []) {
            return [];
        }

        $combinations = [[]];

        foreach ($variantGroups as $variantGroup) {
            $attribute = ProductAttribute::query()->findOrFail($variantGroup['attribute_id']);
            $nextCombinations = [];

            foreach ($combinations as $combination) {
                foreach ($variantGroup['values'] as $value) {
                    $nextCombinations[] = [
                        ...$combination,
                        [
                            'attribute_id' => $attribute->id,
                            'option' => $attribute->name,
                            'value' => $value,
                        ],
                    ];
                }
            }

            $combinations = $nextCombinations;
        }

        return array_map(fn (array $attributes): array => [
            'attributes' => $attributes,
            'label' => collect($attributes)
                ->map(fn (array $attribute): string => $attribute['option'].': '.$attribute['value'])
                ->implode(' / '),
            'stock_quantity' => 0,
        ], $combinations);
    }

    /**
     * @param  array<int, array{attribute_id: int|string, values: array<int, string>}>  $variantGroups
     * @return array<int, array{attribute_id: int, option: string, values: array<int, string>}>
     */
    private function normalizeVariantGroups(array $variantGroups): array
    {
        return array_map(function (array $variantGroup): array {
            $attribute = ProductAttribute::query()->findOrFail($variantGroup['attribute_id']);

            return [
                'attribute_id' => $attribute->id,
                'option' => $attribute->name,
                'values' => array_values($variantGroup['values']),
            ];
        }, $variantGroups);
    }

    /** @param array{attributes: array<int, array{attribute_id: int, value: string}>} $variant */
    private function variantKey(array $variant): string
    {
        $attributes = collect($variant['attributes'])
            ->map(fn (array $attribute): array => [(int) $attribute['attribute_id'], $attribute['value']])
            ->values()
            ->all();

        return base64_encode(json_encode($attributes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }

    /** @param array<int, int|string> $tagIds */
    private function syncProductTags(Product $product, array $tagIds): void
    {
        $tagIds = collect($tagIds)->map(fn (int|string $tagId): int => (int) $tagId)->unique()->values()->all();
        $tags = Tag::query()->whereIn('id', $tagIds)->orderBy('name')->get(['id', 'name']);

        $product->catalogTags()->sync($tags->modelKeys());
        $product->update(['tags' => $tags->pluck('name')->all()]);
    }

    private function storeUpload(UploadedFile $file, string $directory): string
    {
        if ($directory !== 'products/videos') {
            return WebpImage::store($file, $directory);
        }

        $path = $file->storePublicly($directory, 'public');

        if ($path === false) {
            abort(500, 'The product file could not be stored.');
        }

        return $path;
    }

    public function drafts(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $products = Product::query()
            ->where('status', 'draft')
            ->search($search)
            ->latest()
            ->paginate(AdminPagination::perPage(10))
            ->withQueryString();

        return view('admin.products.drafts', compact('products', 'search'));
    }

    public function stocks(Request $request, bool $download = false): View|StreamedResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'stock' => ['nullable', Rule::in(['all', 'in_stock', 'low_stock', 'out_of_stock', 'untracked'])],
            'sort' => ['nullable', Rule::in(['updated', 'name', 'stock_asc', 'stock_desc'])],
            'download' => ['nullable', Rule::in(['csv'])],
        ]);
        $search = trim($filters['q'] ?? '');
        $category = $filters['category'] ?? '';
        $stockFilter = $filters['stock'] ?? 'all';
        $sort = $filters['sort'] ?? 'updated';

        $productsQuery = Product::query()
            ->search($search)
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($stockFilter === 'in_stock', fn ($query) => $query->where('manage_stock', true)->where('stock_quantity', '>', self::LOW_STOCK_THRESHOLD))
            ->when($stockFilter === 'low_stock', fn ($query) => $query->where('manage_stock', true)->whereBetween('stock_quantity', [1, self::LOW_STOCK_THRESHOLD]))
            ->when($stockFilter === 'out_of_stock', fn ($query) => $query->where('manage_stock', true)->where('stock_quantity', 0))
            ->when($stockFilter === 'untracked', fn ($query) => $query->where('manage_stock', false));

        match ($sort) {
            'name' => $productsQuery->orderBy('name'),
            'stock_asc' => $productsQuery->orderBy('stock_quantity')->orderBy('name'),
            'stock_desc' => $productsQuery->orderByDesc('stock_quantity')->orderBy('name'),
            default => $productsQuery->latest('updated_at'),
        };

        if ($download || ($filters['download'] ?? null) === 'csv') {
            return response()->streamDownload(function () use ($productsQuery): void {
                $output = fopen('php://output', 'w');
                fputcsv($output, ['ID', 'Product', 'SKU', 'Category', 'Price', 'Quantity', 'Stock tracking', 'Seller', 'Last updated']);

                foreach ((clone $productsQuery)->cursor() as $product) {
                    fputcsv($output, [
                        $product->id,
                        $product->name,
                        $product->sku,
                        $product->category,
                        $product->sale_price,
                        $product->stock_quantity,
                        $product->manage_stock ? 'Enabled' : 'Disabled',
                        $product->seller,
                        $product->updated_at?->toISOString(),
                    ]);
                }

                fclose($output);
            }, 'stock-products.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        $products = $productsQuery->paginate(AdminPagination::perPage(10))->withQueryString();
        $categories = Product::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        $stats = [
            'total' => Product::query()->count(),
            'inStock' => Product::query()->where('manage_stock', true)->where('stock_quantity', '>', self::LOW_STOCK_THRESHOLD)->count(),
            'lowStock' => Product::query()->where('manage_stock', true)->whereBetween('stock_quantity', [1, self::LOW_STOCK_THRESHOLD])->count(),
            'outOfStock' => Product::query()->where('manage_stock', true)->where('stock_quantity', 0)->count(),
            'untracked' => Product::query()->where('manage_stock', false)->count(),
        ];

        return view('admin.products.stocks', compact('products', 'categories', 'stats', 'search', 'category', 'stockFilter', 'sort'));
    }

    public function exportStocks(Request $request): StreamedResponse
    {
        $response = $this->stocks($request, true);

        if (! $response instanceof StreamedResponse) {
            abort(500, 'The stock export could not be generated.');
        }

        return $response;
    }

    public function createStock(Request $request): View
    {
        $products = Product::query()
            ->orderBy('name')
            ->get([
                'id', 'name', 'sku', 'category', 'brand', 'seller', 'product_type',
                'variant_option', 'variant_value', 'product_attribute_id', 'stock_quantity', 'sale_price',
                'primary_image', 'manage_stock', 'variants',
            ]);
        $products->each(function (Product $product): void {
            $product->setAttribute('variants', $this->stockVariants($product));
        });

        $selectedProductId = $request->integer('product_id');
        $selectedVariantIndex = $request->query('variant_index');

        return view('admin.products.stocks.add', compact('products', 'selectedProductId', 'selectedVariantIndex'));
    }

    public function inventory(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'stock' => ['nullable', 'in:all,in_stock,low_stock,out_of_stock,untracked'],
            'date' => ['nullable', 'in:7,30,365'],
        ]);
        $search = trim($filters['q'] ?? '');
        $category = $filters['category'] ?? '';
        $stockFilter = $filters['stock'] ?? 'all';
        $dateRange = $filters['date'] ?? '';

        $products = Product::query()
            ->with('categoryRecord:id,name')
            ->search($search)
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($stockFilter === 'in_stock', fn ($query) => $query->where('manage_stock', true)->where('stock_quantity', '>', self::LOW_STOCK_THRESHOLD))
            ->when($stockFilter === 'low_stock', fn ($query) => $query->where('manage_stock', true)->whereBetween('stock_quantity', [1, self::LOW_STOCK_THRESHOLD]))
            ->when($stockFilter === 'out_of_stock', fn ($query) => $query->where('manage_stock', true)->where('stock_quantity', 0))
            ->when($stockFilter === 'untracked', fn ($query) => $query->where('manage_stock', false))
            ->when($dateRange !== '', fn ($query) => $query->where('created_at', '>=', now()->subDays((int) $dateRange)))
            ->latest('updated_at')
            ->paginate(AdminPagination::perPage(10))
            ->withQueryString();

        $categories = Product::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $stats = [
            'total' => Product::query()->count(),
            'inStock' => Product::query()->where('manage_stock', true)->where('stock_quantity', '>', self::LOW_STOCK_THRESHOLD)->count(),
            'lowStock' => Product::query()->where('manage_stock', true)->whereBetween('stock_quantity', [1, self::LOW_STOCK_THRESHOLD])->count(),
            'outOfStock' => Product::query()->where('manage_stock', true)->where('stock_quantity', 0)->count(),
            'untracked' => Product::query()->where('manage_stock', false)->count(),
        ];

        return view('admin.inventory', compact('products', 'categories', 'stats', 'search', 'category', 'stockFilter', 'dateRange'));
    }

    public function inventoryShow(Product $product): View
    {
        $movements = $product->inventoryMovements()
            ->with('admin:id,name')
            ->latest()
            ->paginate(AdminPagination::perPage(15));
        $variants = $this->stockVariants($product);

        return view('admin.inventory.show', compact('product', 'movements', 'variants'));
    }

    /** @return array<int, array<string, mixed>> */
    private function stockVariants(Product $product): array
    {
        $variants = $product->variants ?? [];
        if ($product->product_type !== 'variable' || $variants !== [] || $product->product_attribute_id === null || $product->variant_value === null) {
            return $variants;
        }

        $attribute = ProductAttribute::query()->find($product->product_attribute_id);
        if ($attribute === null) {
            return [];
        }

        return [[
            'attributes' => [[
                'attribute_id' => $attribute->id,
                'option' => $attribute->name,
                'value' => $product->variant_value,
            ]],
            'label' => $attribute->name.': '.$product->variant_value,
            'stock_quantity' => $product->stock_quantity,
        ]];
    }

    public function storeStock(Request $request): RedirectResponse
    {
        $maximumStock = 4294967295;
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', "max:{$maximumStock}"],
            'variant_index' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        DB::transaction(function () use ($validated, $maximumStock): void {
            $product = Product::query()
                ->whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $variantIndex = $validated['variant_index'] ?? null;
            $variants = $this->stockVariants($product);
            if ($product->product_type === 'variable' && $variants === []) {
                throw ValidationException::withMessages([
                    'variant_index' => 'This product has no active variations available for stock.',
                ]);
            }

            if ($product->product_type === 'variable' && $variantIndex === null) {
                throw ValidationException::withMessages([
                    'variant_index' => 'Choose an active product variation before adding stock.',
                ]);
            }

            $variantStock = 0;
            $variantLabel = null;
            if ($variantIndex !== null) {
                if ($product->product_type !== 'variable' || ! isset($variants[$variantIndex]['attributes'])) {
                    throw ValidationException::withMessages([
                        'variant_index' => 'Choose an active variation for this product.',
                    ]);
                }

                $variantStock = (int) ($variants[$variantIndex]['stock_quantity'] ?? 0);
                $variantLabel = $variants[$variantIndex]['label'] ?? null;
            }

            $stockBefore = (int) $product->stock_quantity;

            if ($validated['quantity'] > $maximumStock - $product->stock_quantity
                || ($variantIndex !== null && $validated['quantity'] > $maximumStock - $variantStock)) {
                throw ValidationException::withMessages([
                    'quantity' => 'The added quantity exceeds the maximum stock this product can hold.',
                ]);
            }

            if ($variantIndex !== null) {
                $variants[$variantIndex]['stock_quantity'] = $variantStock + $validated['quantity'];
                $product->variants = $variants;
                $product->stock_quantity += $validated['quantity'];
                $product->manage_stock = true;
                $product->save();
            } else {
                $product->increment('stock_quantity', $validated['quantity'], ['manage_stock' => true]);
            }

            InventoryMovement::query()->create([
                'product_id' => $product->id,
                'admin_id' => auth('admin')->id(),
                'type' => 'addition',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $stockBefore + $validated['quantity'],
                'variant_index' => $variantIndex,
                'variant_label' => $variantLabel,
            ]);
        });

        return redirect()
            ->route('admin.products.stocks.create', array_filter([
                'product_id' => $validated['product_id'],
                'variant_index' => $validated['variant_index'] ?? null,
            ], fn ($value): bool => $value !== null))
            ->with('success', 'Stock quantity added successfully.');
    }

    public function storeInventorySale(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'variant_index' => ['nullable', 'integer', 'min:0', 'max:99'],
            'reference' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($product, $validated): void {
            $lockedProduct = Product::query()->whereKey($product->id)->lockForUpdate()->firstOrFail();
            $variantIndex = $validated['variant_index'] ?? null;
            $variants = $this->stockVariants($lockedProduct);

            if ($lockedProduct->product_type === 'variable' && $variantIndex === null) {
                throw ValidationException::withMessages([
                    'variant_index' => 'Choose the variation sold.',
                ]);
            }

            $variantLabel = null;
            if ($variantIndex !== null) {
                if ($lockedProduct->product_type !== 'variable' || ! isset($variants[$variantIndex]['attributes'])) {
                    throw ValidationException::withMessages([
                        'variant_index' => 'Choose an active variation for this product.',
                    ]);
                }

                $variantStock = (int) ($variants[$variantIndex]['stock_quantity'] ?? 0);
                if ($validated['quantity'] > $variantStock) {
                    throw ValidationException::withMessages([
                        'quantity' => 'The sale quantity exceeds this variation’s available stock.',
                    ]);
                }

                $variants[$variantIndex]['stock_quantity'] = $variantStock - $validated['quantity'];
                $variantLabel = $variants[$variantIndex]['label'] ?? null;
            }

            if ($validated['quantity'] > $lockedProduct->stock_quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'The sale quantity exceeds the product’s available stock.',
                ]);
            }

            $stockBefore = (int) $lockedProduct->stock_quantity;
            $lockedProduct->stock_quantity -= $validated['quantity'];
            if ($variantIndex !== null) {
                $lockedProduct->variants = $variants;
            }
            $lockedProduct->manage_stock = true;
            $lockedProduct->save();

            InventoryMovement::query()->create([
                'product_id' => $lockedProduct->id,
                'admin_id' => auth('admin')->id(),
                'type' => 'sale',
                'quantity' => $validated['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $lockedProduct->stock_quantity,
                'variant_index' => $variantIndex,
                'variant_label' => $variantLabel,
                'reference' => $validated['reference'] ?? null,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()->route('admin.inventory.show', $product)->with('success', 'Sale recorded and stock updated.');
    }

    public function reviews(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'rating' => ['nullable', 'in:1,2,3,4,5'],
            'product' => ['nullable', 'integer', 'exists:products,id'],
            'dateFrom' => ['nullable', 'date_format:Y-m-d'],
            'dateTo' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dateFrom'],
        ]);
        $search = trim($filters['search'] ?? '');
        $rating = $filters['rating'] ?? null;
        $productId = $filters['product'] ?? null;
        $dateFrom = $filters['dateFrom'] ?? null;
        $dateTo = $filters['dateTo'] ?? null;
        $products = Product::query()
            ->whereLike('name', "%{$search}%")
            ->when(is_numeric($productId), fn ($query) => $query->whereKey((int) $productId))
            ->when(in_array((string) $rating, ['1', '2', '3', '4', '5'], true), fn ($query) => $query->whereHas('reviews', fn ($reviews) => $reviews->where('rating', (int) $rating)))
            ->when($dateFrom, fn ($query) => $query->whereHas('reviews', fn ($reviews) => $reviews->whereDate('created_at', '>=', $dateFrom)))
            ->when($dateTo, fn ($query) => $query->whereHas('reviews', fn ($reviews) => $reviews->whereDate('created_at', '<=', $dateTo)))
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->addSelect(['last_review_at' => ProductReview::query()
                ->select('created_at')
                ->whereColumn('product_id', 'products.id')
                ->latest()
                ->limit(1)])
            ->latest('products.id')
            ->paginate(AdminPagination::perPage(15))
            ->withQueryString();

        $productCount = Product::query()->count();
        $reviewCount = ProductReview::query()->count();
        $averageRating = ProductReview::query()->avg('rating');

        $availableProducts = Product::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.products.review', compact('products', 'search', 'rating', 'productId', 'dateFrom', 'dateTo', 'availableProducts', 'productCount', 'reviewCount', 'averageRating'));
    }

    public function productReviews(Product $product): View
    {
        $reviews = $product->reviews()
            ->with('user:id,name')
            ->latest()
            ->paginate(AdminPagination::perPage(15));

        return view('admin.products.review-details', compact('product', 'reviews'));
    }
}
