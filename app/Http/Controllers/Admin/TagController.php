<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Support\AdminPagination;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $categoryId = $request->string('category')->trim()->toString();
        $dateRange = $request->string('date')->trim()->toString();
        $categories = Category::query()->orderBy('name')->get(['id', 'name']);

        $items = Tag::query()
            ->with(['creator', 'products.categoryRecord'])
            ->withCount('products')
            ->when($search !== '', fn (Builder $query): Builder => $query->whereLike('name', "%{$search}%"))
            ->when($categoryId !== '' && ctype_digit($categoryId), fn (Builder $query): Builder => $query->whereHas('products', fn (Builder $products): Builder => $products->where('category_id', (int) $categoryId)))
            ->when(in_array($dateRange, ['7', '30', '365'], true), fn (Builder $query): Builder => $query->where('created_at', '>=', now()->subDays((int) $dateRange)))
            ->orderBy('name')
            ->paginate(AdminPagination::perPage(10))
            ->withQueryString();

        foreach ($items as $tag) {
            $tag->setAttribute('category_names', $tag->products
                ->map(fn (Product $product): ?string => $product->categoryRecord?->name ?? $product->category)
                ->filter()
                ->unique()
                ->values());
        }

        return view('admin.catalog-metadata.index', [
            'items' => $items,
            'search' => $search,
            'title' => 'Tags List',
            'type' => 'tags',
            'categories' => $categories,
            'dateRange' => $dateRange,
        ]);
    }

    public function create(): View
    {
        return view('admin.tags.form', ['tag' => new Tag, 'isEditing' => false]);
    }

    public function store(StoreTagRequest $request): RedirectResponse
    {
        Tag::query()->create([
            ...$request->validated(),
            'created_by' => auth('admin')->id(),
        ]);

        return redirect()->route('admin.tags.index')->with('success', 'Tag created successfully.');
    }

    public function edit(Tag $tag): View
    {
        return view('admin.tags.form', ['tag' => $tag, 'isEditing' => true]);
    }

    public function update(StoreTagRequest $request, Tag $tag): RedirectResponse
    {
        $previousName = $tag->name;
        $newName = $request->validated('name');

        DB::transaction(function () use ($request, $tag, $previousName, $newName): void {
            $tag->update($request->validated());

            if ($previousName !== $newName) {
                $this->updateProductTagNames($tag, $previousName, $newName);
            }
        });

        return redirect()->route('admin.tags.index')->with('success', 'Tag updated successfully.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        DB::transaction(function () use ($tag): void {
            $this->removeProductTagNames($tag);
            $tag->delete();
        });

        return redirect()->route('admin.tags.index')->with('success', 'Tag deleted and removed from its products.');
    }

    private function updateProductTagNames(Tag $tag, string $previousName, string $newName): void
    {
        Product::query()
            ->whereHas('catalogTags', fn (Builder $query): Builder => $query->whereKey($tag->id))
            ->chunkById(100, function (Collection $products) use ($previousName, $newName): void {
                foreach ($products as $product) {
                    $product->update([
                        'tags' => collect($product->tags ?? [])
                            ->map(fn (string $name): string => $name === $previousName ? $newName : $name)
                            ->unique()
                            ->values()
                            ->all(),
                    ]);
                }
            });
    }

    private function removeProductTagNames(Tag $tag): void
    {
        Product::query()
            ->whereHas('catalogTags', fn (Builder $query): Builder => $query->whereKey($tag->id))
            ->chunkById(100, function (Collection $products) use ($tag): void {
                foreach ($products as $product) {
                    $product->update([
                        'tags' => collect($product->tags ?? [])
                            ->reject(fn (string $name): bool => mb_strtolower($name) === mb_strtolower($tag->name))
                            ->values()
                            ->all(),
                    ]);
                }
            });
    }
}
