<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $allCategories = Category::query()
            ->with(['creator', 'parent'])
            ->withCount(['products', 'children'])
            ->orderBy('name')
            ->get();
        $childrenByParent = $allCategories
            ->filter(fn (Category $category): bool => $category->parent_id !== null)
            ->groupBy('parent_id');
        $rootCategories = $allCategories
            ->filter(fn (Category $category): bool => $category->parent_id === null)
            ->filter(fn (Category $category): bool => $search === '' || $this->categoryTreeMatches($category, $search, $childrenByParent))
            ->values();
        $perPage = 10;
        $page = max(1, $request->integer('page', 1));
        $pageRoots = $rootCategories->forPage($page, $perPage)->values();
        $visibleCategories = $pageRoots->values();

        foreach ($pageRoots as $index => $rootCategory) {
            $rootNumber = (string) ((($page - 1) * $perPage) + $index + 1);
            $this->attachCategoryTree($rootCategory, $rootNumber, 0, $childrenByParent);
        }

        $categories = new LengthAwarePaginator(
            $visibleCategories,
            $rootCategories->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        return view('admin.categories.index', compact('categories', 'search'));
    }

    /**
     * @param  Collection<int, Collection<int, Category>>  $childrenByParent
     */
    private function categoryTreeMatches(Category $category, string $search, Collection $childrenByParent): bool
    {
        if (str_contains(mb_strtolower($category->name), mb_strtolower($search))) {
            return true;
        }

        foreach ($childrenByParent->get($category->id, collect()) as $childCategory) {
            if ($this->categoryTreeMatches($childCategory, $search, $childrenByParent)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  Collection<int, Collection<int, Category>>  $childrenByParent
     * @param  Collection<int, Category>  $flattenedCategories
     */
    private function attachCategoryTree(
        Category $category,
        string $hierarchyNumber,
        int $depth,
        Collection $childrenByParent,
    ): void {
        $category->setAttribute('hierarchy_number', $hierarchyNumber);
        $category->setAttribute('hierarchy_depth', $depth);

        $children = $childrenByParent->get($category->id, collect())->values();
        foreach ($children as $index => $childCategory) {
            $this->attachCategoryTree(
                $childCategory,
                $hierarchyNumber.'.'.$this->alphabeticalSuffix($index + 1),
                $depth + 1,
                $childrenByParent,
            );
        }

        $category->setRelation('children', $children);
    }

    private function alphabeticalSuffix(int $index): string
    {
        $suffix = '';

        while ($index > 0) {
            $index--;
            $suffix = chr(97 + ($index % 26)).$suffix;
            $index = intdiv($index, 26);
        }

        return $suffix;
    }

    public function create(Request $request): View
    {
        $categories = Category::query()->with('parent')->orderBy('name')->get();
        $parentId = $request->query('parent_id');

        return view('admin.categories.create', compact('categories', 'parentId'));
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $attributes = $request->validated();
        $image = $attributes['image'] ?? null;
        unset($attributes['image']);

        if ($image instanceof UploadedFile) {
            $imagePath = $image->storePublicly('categories', 'public');

            if ($imagePath === false) {
                abort(500, 'The category image could not be stored.');
            }

            $attributes['image'] = $imagePath;
        }

        $attributes['created_by'] = auth('admin')->id();
        Category::create($attributes);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $image = $category->image;
        $category->delete();

        if ($image !== null) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
