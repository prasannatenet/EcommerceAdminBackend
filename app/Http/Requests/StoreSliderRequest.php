<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSliderRequest extends FormRequest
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
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'slider_name' => ['required', 'string', 'max:255'],
            'desktop_image' => [$this->route('slider') ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,gif,webp,bmp,avif', 'max:5120'],
            'mobile_image' => [$this->route('slider') ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,gif,webp,bmp,avif', 'max:5120'],
            'image_link' => $this->linkRules(),
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'button_1' => ['nullable', 'string', 'max:255', 'required_with:button_1_link'],
            'button_1_link' => [...$this->linkRules(), 'required_with:button_1'],
            'button_2' => ['nullable', 'string', 'max:255', 'required_with:button_2_link'],
            'button_2_link' => [...$this->linkRules(), 'required_with:button_2'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    /** @return array<mixed> */
    private function linkRules(): array
    {
        return ['nullable', 'string', 'max:2048', function (string $attribute, mixed $value, Closure $fail): void {
            if (is_string($value) && str_starts_with($value, '/') && ! str_starts_with($value, '//') && ! str_contains($value, '\\')) {
                return;
            }
            if (is_string($value) && filter_var($value, FILTER_VALIDATE_URL) && in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true)) {
                return;
            }
            $fail('The '.$attribute.' must be a website URL or a path starting with /.');
        }];
    }
}
