<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalculateQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'color_id' => [
                'required',
                'integer',
                Rule::exists('product_colors', 'id')->where('product_id', $product->id)->where('is_active', true),
            ],
            'width_cm' => ['required', 'integer', 'between:'.$product->min_width_cm.','.$product->max_width_cm],
            'height_cm' => ['required', 'integer', 'between:'.$product->min_height_cm.','.$product->max_height_cm],
            'include_installation' => ['sometimes', 'boolean'],
            'include_technical_visit' => ['sometimes', 'boolean'],
        ];
    }
}
