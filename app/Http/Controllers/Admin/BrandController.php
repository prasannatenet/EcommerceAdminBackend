<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Models\Brand;
use App\Models\Product;
use App\Support\AdminPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $items = Brand::query()
            ->withCount('products')
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->orderBy('name')
            ->paginate(AdminPagination::perPage(12))
            ->withQueryString();

        return view('admin.catalog-metadata.index', [
            'items' => $items,
            'search' => $search,
            'title' => 'Brand List',
            'type' => 'brands',
            'dateRange' => '',
        ]);
    }

    public function create(): View
    {
        return view('admin.brands.form', ['brand' => new Brand, 'isEditing' => false]);
    }

    public function store(StoreBrandRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->except(['banner', 'logo']);
        $attributes['banner'] = $this->storeUpload($request->file('banner'), 'brands/banners');
        $attributes['logo'] = $this->storeUpload($request->file('logo'), 'brands/logos');
        $attributes['created_by'] = auth('admin')->id();
        Brand::query()->create($attributes);

        return redirect()->route('admin.brands.index')->with('success', 'Brand created successfully.');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.form', ['brand' => $brand, 'isEditing' => true]);
    }

    public function update(StoreBrandRequest $request, Brand $brand): RedirectResponse
    {
        $attributes = $request->safe()->except(['banner', 'logo']);
        $previousMedia = [];
        foreach (['banner', 'logo'] as $field) {
            $upload = $request->file($field);
            if ($upload instanceof UploadedFile) {
                $previousMedia[] = $brand->{$field};
                $attributes[$field] = $this->storeUpload($upload, "brands/{$field}s");
            }
        }

        $brand->update($attributes);
        if ($brand->wasChanged('name')) {
            Product::query()->where('brand_id', $brand->id)->update(['brand' => $brand->name]);
        }
        Storage::disk('public')->delete(array_filter($previousMedia));

        return redirect()->route('admin.brands.index')->with('success', 'Brand updated successfully.');
    }

    private function storeUpload(?UploadedFile $file, string $directory): ?string
    {
        if ($file === null) {
            return null;
        }

        $path = $file->storePublicly($directory, 'public');
        if (! is_string($path)) {
            abort(500, 'The brand image could not be stored.');
        }

        return $path;
    }
}
