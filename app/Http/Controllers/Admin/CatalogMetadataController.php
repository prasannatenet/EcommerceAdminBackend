<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\AdminPagination;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CatalogMetadataController extends Controller
{
    public function brands(Request $request): View
    {
        $brands = Product::query()->whereNotNull('brand')->where('brand', '!=', '')
            ->get(['brand', 'primary_image', 'created_at'])
            ->groupBy(fn (Product $product): string => trim((string) $product->brand))
            ->map(fn (Collection $group, string $name): object => (object) [
                'name' => $name,
                'image' => $group->first()->primary_image,
                'products_count' => $group->count(),
                'created_at' => $group->min('created_at'),
            ])->filter(fn (object $brand): bool => $brand->name !== '');

        return $this->listView($request, 'brands', 'Brand List', $brands);
    }

    /** @param Collection<int, object> $items */
    private function listView(Request $request, string $type, string $title, Collection $items, array $extra = []): View
    {
        $search = $request->string('q')->trim()->toString();
        $items = $items->filter(fn (object $item): bool => $search === '' || str_contains(mb_strtolower($item->name), mb_strtolower($search)))
            ->sortBy('name')->values();
        $dateRange = $request->string('date')->trim()->toString();
        if (in_array($dateRange, ['7', '30', '365'], true)) {
            $items = $items->filter(fn (object $item): bool => $item->created_at !== null && $item->created_at->gte(now()->subDays((int) $dateRange)))->values();
        }

        $perPage = AdminPagination::perPage($type === 'brands' ? 12 : 10, $request);
        $page = max(1, $request->integer('page', 1));
        $items = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        return view('admin.catalog-metadata.index', array_merge(compact('items', 'search', 'title', 'type', 'dateRange'), $extra));
    }
}
