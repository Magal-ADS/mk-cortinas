<?php

namespace App\Http\Requests;

use App\Enums\PricingMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->filled('slug') ? Str::slug((string) $this->input('slug')) : Str::slug((string) $this->input('name')),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'curtain_model_id' => ['required', 'integer', Rule::exists('curtain_models', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($product?->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
            'pricing_method' => ['required', Rule::enum(PricingMethod::class)],
            'unit_price' => ['required', 'regex:/^\d{1,8}(\.\d{1,2})?$/'],
            'installation_price' => ['nullable', 'regex:/^\d{1,8}(\.\d{1,2})?$/'],
            'technical_visit_price' => ['nullable', 'regex:/^\d{1,8}(\.\d{1,2})?$/'],
            'min_width_cm' => ['required', 'integer', 'between:1,10000'],
            'max_width_cm' => ['required', 'integer', 'between:1,10000', 'gte:min_width_cm'],
            'min_height_cm' => ['required', 'integer', 'between:1,10000'],
            'max_height_cm' => ['required', 'integer', 'between:1,10000', 'gte:min_height_cm'],
        ];
    }

    public function unitPriceCents(): int
    {
        return $this->moneyToCents((string) $this->validated('unit_price'));
    }

    public function installationPriceCents(): ?int
    {
        return $this->optionalPriceCents('installation_price');
    }

    public function technicalVisitPriceCents(): ?int
    {
        return $this->optionalPriceCents('technical_visit_price');
    }

    private function optionalPriceCents(string $field): ?int
    {
        $value = $this->validated($field);

        return $value === null || $value === '' ? null : $this->moneyToCents((string) $value);
    }

    private function moneyToCents(string $value): int
    {
        [$reais, $centavos] = array_pad(explode('.', $value, 2), 2, '');

        return ((int) $reais * 100) + (int) str_pad($centavos, 2, '0');
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'unit_price.regex' => 'Informe o preço em reais com até duas casas decimais, usando ponto.',
            'installation_price.regex' => 'Informe a instalação em reais com até duas casas decimais, usando ponto.',
            'technical_visit_price.regex' => 'Informe a visita em reais com até duas casas decimais, usando ponto.',
            'max_width_cm.gte' => 'A largura máxima deve ser maior ou igual à mínima.',
            'max_height_cm.gte' => 'A altura máxima deve ser maior ou igual à mínima.',
        ];
    }
}
