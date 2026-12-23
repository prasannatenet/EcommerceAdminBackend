@php
  $childCategories = $category->children;
  $hasChildCategories = $childCategories->isNotEmpty();
  $childPanelId = 'category-children-'.$category->id;
@endphp

<tr class="border-b border-gray-500/20 transition-colors hover:bg-gray-50/50" data-category-tree-row>
  <td class="whitespace-nowrap px-4 py-3 align-middle">
    <div class="flex items-center gap-2">
      <input type="checkbox" aria-label="Select {{ $category->name }}" class="rounded border-gray-300 text-primary focus:ring-primary">
      @if ($hasChildCategories)
        <button type="button" class="flex size-6 shrink-0 items-center justify-center rounded text-light-secondary-text transition-colors hover:bg-gray-100" aria-label="Collapse {{ $category->name }} subcategories" aria-expanded="true" aria-controls="{{ $childPanelId }}" data-category-tree-toggle>
          <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5 9.25a.75.75 0 0 0 0 1.5h10a.75.75 0 0 0 0-1.5z"></path><path class="hidden" data-category-toggle-plus d="M9.25 5a.75.75 0 0 1 1.5 0v4.25H15a.75.75 0 0 1 0 1.5h-4.25V15a.75.75 0 0 1-1.5 0v-4.25H5a.75.75 0 0 1 0-1.5h4.25z"></path></svg>
        </button>
      @else
        <span class="size-6 shrink-0" aria-hidden="true"></span>
      @endif
    </div>
  </td>
  <td class="whitespace-nowrap px-4 py-3 text-sm text-light-secondary-text">{{ $category->hierarchy_number }}</td>
  <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-light-secondary-text">{{ sprintf('%s-%04d', $category->parent_id ? 'SUB' : 'CAT', $category->id) }}</td>
  <td class="px-4 py-3">
    @if ($category->image)
      <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name }}" class="size-10 rounded-lg object-cover">
    @else
      <span class="flex size-10 items-center justify-center rounded-lg bg-gray-100 text-sm font-semibold text-light-secondary-text">{{ mb_substr($category->name, 0, 1) }}</span>
    @endif
  </td>
  <td class="px-4 py-3">
    <div class="min-w-0" @if ($depth > 0) style="padding-left: {{ min($depth, 5) * 1.25 }}rem" @endif>
      <span class="block truncate text-sm font-semibold text-light-primary-text" data-category-name>{{ $category->name }}</span>
      <span class="block text-xs text-light-secondary-text">{{ $depth === 0 ? 'Parent category' : 'Sub-category' }} · {{ $category->products_count }} products</span>
    </div>
  </td>
  <td class="whitespace-nowrap px-4 py-3 text-sm text-light-secondary-text">{{ $category->creator?->name ?? '—' }}</td>
  <td class="whitespace-nowrap px-4 py-3 text-sm text-light-secondary-text">{{ $category->created_at?->format('d M, Y') ?? '—' }}</td>
  <td class="whitespace-nowrap px-4 py-3 text-sm text-light-secondary-text">{{ $category->parent?->name ?? '—' }}</td>
  <td class="sticky right-0 z-10 whitespace-nowrap bg-white px-4 py-3 shadow-[-8px_0_12px_-10px_rgba(0,0,0,0.25)]">
    <div class="flex items-center gap-1">
      <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-primary" aria-label="Edit {{ $category->name }}" title="Edit category">
        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13.586 3.586a2 2 0 0 1 2.828 2.828l-8.5 8.5a1 1 0 0 1-.464.263l-3.5.875.875-3.5a1 1 0 0 1 .263-.464zM12.172 5 5.8 11.372l-.44 1.768 1.768-.442L13.5 6.328z"/><path d="M4 16.5a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H4.75a.75.75 0 0 1-.75-.75"/></svg>
      </a>
      <a href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}" class="inline-flex size-8 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-primary" aria-label="Add subcategory under {{ $category->name }}" title="Add subcategory">
        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.25 5a.75.75 0 0 1 1.5 0v4.25H15a.75.75 0 0 1 0 1.5h-4.25V15a.75.75 0 0 1-1.5 0v-4.25H5a.75.75 0 0 1 0-1.5h4.25z" /></svg>
      </a>
      <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-delete-message="Delete this category? Its subcategories will become top-level categories.">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex size-8 items-center justify-center rounded-lg text-error transition-colors hover:bg-red-50" aria-label="Delete {{ $category->name }}" title="Delete category">
          <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.5 2.5A1.5 1.5 0 0 0 7 4H4.75a.75.75 0 0 0 0 1.5h.56l.67 10.03A2.75 2.75 0 0 0 8.72 18h2.56a2.75 2.75 0 0 0 2.74-2.47l.67-10.03h.56a.75.75 0 0 0 0-1.5H13a1.5 1.5 0 0 0-1.5-1.5zM8.5 4a.5.5 0 0 0-.5.5h4a.5.5 0 0 0-.5-.5zm-.1 3.75a.75.75 0 0 1 1.5 0v6a.75.75 0 0 1-1.5 0zm3.2 0a.75.75 0 0 1 1.5 0v6a.75.75 0 0 1-1.5 0z" clip-rule="evenodd"/></svg>
        </button>
      </form>
    </div>
  </td>
</tr>
@if ($hasChildCategories)
  <tr id="{{ $childPanelId }}" data-category-children>
    <td colspan="9" class="border-b border-gray-200 bg-gray-50/40 px-4 py-1">
      <table class="w-full border-collapse text-left"><tbody>
        @foreach ($childCategories as $childCategory)
          @include('admin.categories._table-row', ['category' => $childCategory, 'depth' => $depth + 1])
        @endforeach
      </tbody></table>
    </td>
  </tr>
@endif
