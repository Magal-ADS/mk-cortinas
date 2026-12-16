<?php

namespace App\Http\Requests;

use App\Enums\PricingMethod;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalculateAdminQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $product = Product::query()->find($this->integer('product_id'));
        $profileId = $product?->curtainPricingProfile?->id ?? 0;

        return [
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('pricing_method', PricingMethod::CustomCurtain->value)],
            'width_cm' => ['required', 'integer', 'between:1,10000'],
            'height_cm' => ['required', 'integer', 'between:1,10000'],
            'material_combination_id' => ['required', 'integer', Rule::exists('material_combinations', 'id')->where('curtain_pricing_profile_id', $profileId)->where('is_active', true)],
            'pleat_option_id' => ['required', 'integer', Rule::exists('pleat_options', 'id')->where('curtain_pricing_profile_id', $profileId)->where('is_active', true)],
            'rod_option_id' => ['required', 'integer', Rule::exists('rod_options', 'id')->where('curtain_pricing_profile_id', $profileId)->where('is_active', true)],
            'parts_override' => ['nullable', 'integer', 'between:1,20'],
            'installation_price' => ['nullable', 'regex:/^\d{1,6}([,.]\d{1,2})?$/'],
        ];
    }
}
