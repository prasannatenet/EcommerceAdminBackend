<?php

namespace App\Http\Requests;

use App\Models\Brand;
use App\Models\ProductAttribute;
use App\Models\Tag;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($this->route('product'))],
            'category' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'product_type' => ['required', Rule::in(['simple', 'variable'])],
            'brand_id' => ['nullable', 'integer', Rule::exists('brands', 'id')],
            'seller' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string'],
            'primary_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:3072'],
            'additional_images' => ['nullable', 'array', 'max:4'],
            'additional_images.*' => ['image', 'mimes:jpg,jpeg,png,gif,webp', 'max:3072'],
            'product_video' => ['nullable', 'file', 'mimes:mp4,mov,avi,wmv', 'max:5120'],
            'variant_option' => ['nullable', 'string', 'max:100'],
            'product_attribute_id' => ['nullable', 'integer', Rule::exists('product_attributes', 'id')],
            'variant_value' => ['nullable', 'string', 'max:255'],
            'variant_groups' => ['nullable', 'array', 'max:5'],
            'variant_groups.*.attribute_id' => ['required', 'integer', 'distinct', Rule::exists('product_attributes', 'id')],
            'variant_groups.*.values' => ['required', 'array', 'min:1', 'max:20'],
            'variant_groups.*.values.*' => ['required', 'string', 'max:255', 'distinct'],
            'excluded_variant_keys' => ['nullable', 'array', 'max:100'],
            'excluded_variant_keys.*' => ['required', 'string', 'max:2048', 'distinct'],
            'variants' => ['nullable', 'array', 'max:20'],
            'variants.*.option' => ['required', 'string', 'max:100'],
            'variants.*.value' => ['required', 'string', 'max:255'],
            'tag_ids' => ['nullable', 'array', 'max:20'],
            'tag_ids.*' => ['integer', 'distinct', Rule::exists('tags', 'id')],
            'regular_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'discount_type' => ['required', Rule::in(['none', 'percentage', 'fixed'])],
            'discount_value' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'price_change_reason' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($this->route('product'))],
            'stock_quantity' => ['nullable', 'integer', 'min:0', 'max:4294967295'],
            'manage_stock' => ['sometimes', 'boolean'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'return_days' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'exchange_days' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'upsell_search' => ['nullable', 'string', 'max:255'],
            'cross_sell_category' => ['nullable', 'string', 'max:255'],
            'cross_sell_search' => ['nullable', 'string', 'max:255'],
            'discount_title' => ['nullable', 'string', 'max:255'],
            'promotional_discount_price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'discount_duration' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['published', 'draft', 'pending'])],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $currentProduct = $this->route('product');
            if ($this->input('product_type') === 'variable') {
                $variantGroups = $this->input('variant_groups') ?? [];
                if ($variantGroups === [] && (! $this->filled('product_attribute_id') || ! $this->filled('variant_value'))) {
                    $validator->errors()->add('variant_groups', 'Add at least one variation attribute and choose a value.');
                }

                $existingAttributeIds = collect($currentProduct?->variants ?? [])
                    ->flatMap(fn (array $variant): array => collect($variant['attributes'] ?? [])->pluck('attribute_id')->all())
                    ->merge($currentProduct?->product_attribute_id ? [$currentProduct->product_attribute_id] : [])
                    ->map(fn (int|string $attributeId): int => (int) $attributeId);
                $combinationCount = 1;

                foreach ($variantGroups as $index => $variantGroup) {
                    $attributeId = $variantGroup['attribute_id'] ?? null;
                    $attribute = is_numeric($attributeId) ? ProductAttribute::query()->find((int) $attributeId) : null;
                    if ($attribute === null) {
                        continue;
                    }

                    if ($attribute->status !== 'published' && ! $existingAttributeIds->contains($attribute->id)) {
                        $validator->errors()->add("variant_groups.{$index}.attribute_id", 'Choose a published attribute.');
                    }

                    $selectedValues = $variantGroup['values'] ?? [];
                    $combinationCount *= max(1, count($selectedValues));
                    foreach ($selectedValues as $valueIndex => $value) {
                        if (! in_array($value, $attribute->options ?? [], true)) {
                            $validator->errors()->add("variant_groups.{$index}.values.{$valueIndex}", 'Choose a value from the selected attribute.');
                        }
                    }
                }

                if (count($variantGroups) > 0 && $combinationCount > 100) {
                    $validator->errors()->add('variant_groups', 'A product can have no more than 100 variation combinations.');
                }

                $attribute = ProductAttribute::query()->find($this->input('product_attribute_id'));
                if ($attribute !== null) {
                    if ($attribute->status !== 'published' && $currentProduct?->product_attribute_id !== $attribute->id) {
                        $validator->errors()->add('product_attribute_id', 'Choose a published attribute.');
                    }

                    if (! in_array($this->input('variant_value'), $attribute->options ?? [], true)) {
                        $validator->errors()->add('variant_value', 'Choose a value from the selected attribute.');
                    }
                }
            }

            $selectedTagIds = collect($this->input('tag_ids', []))->filter()->map(fn ($tagId): int => (int) $tagId);
            $existingTagIds = $currentProduct?->catalogTags()->pluck('tags.id')->map(fn ($tagId): int => (int) $tagId) ?? collect();
            Tag::query()->whereIn('id', $selectedTagIds)->where('status', '!=', 'published')->get()->each(function (Tag $tag) use ($existingTagIds, $validator): void {
                if (! $existingTagIds->contains($tag->id)) {
                    $validator->errors()->add('tag_ids', "The {$tag->name} tag is not published.");
                }
            });

            $selectedBrandId = $this->input('brand_id');
            $brand = $selectedBrandId ? Brand::query()->find($selectedBrandId) : null;
            if ($brand !== null && $brand->status !== 'published' && (int) $currentProduct?->brand_id !== $brand->id) {
                $validator->errors()->add('brand_id', 'Choose a published brand.');
            }
        });
    }
}
