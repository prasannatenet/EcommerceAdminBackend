<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBrandRequest extends FormRequest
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
        $brand = $this->route('brand');

        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('brands', 'name')->ignore($brand)],
            'slug' => ['required', 'string', 'max:180', 'alpha_dash', Rule::unique('brands', 'slug')->ignore($brand)],
            'website_url' => ['nullable', 'url', 'max:255'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp,bmp,avif', 'max:3072'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp,bmp,avif', 'max:3072'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['published', 'draft'])],
            'is_featured' => ['required', 'boolean'],
        ];
    }
}
