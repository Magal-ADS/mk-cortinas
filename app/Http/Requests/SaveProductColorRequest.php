<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProductColorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $product = $this->route('product');
        $color = $this->route('color');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('product_colors', 'name')->where('product_id', $product->id)->ignore($color?->id)],
            'hex_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
