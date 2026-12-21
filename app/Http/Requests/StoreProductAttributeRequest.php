<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductAttributeRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('product_attributes', 'name')->ignore($this->route('attribute'))],
            'options' => ['required', 'array', 'min:1', 'max:40'],
            'options.*' => ['required', 'string', 'max:255', 'distinct:ignore_case'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['published', 'draft'])],
        ];
    }
}
