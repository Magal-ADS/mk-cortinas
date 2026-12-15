<?php

namespace App\Http\Requests;

use App\Models\InstallationRule;
use App\Models\MaterialCombination;
use App\Models\PartRule;
use App\Models\PleatOption;
use App\Support\CommercialSettings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveCommercialSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $values = [];

        foreach (CommercialSettings::booleanFields($this->section()) as $field) {
            $values[$field] = $this->boolean($field);
        }

        $this->merge($values);
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $id = (int) $this->route('record');
        $name = ['required', 'string', 'max:255'];
        $active = ['required', 'boolean'];
        $cm = ['required', 'integer', 'min:1', 'max:10000'];
        $money = ['required', 'regex:/^\d{1,8}(\.\d{1,2})?$/'];
        $profile = ['required', 'integer', Rule::exists('curtain_pricing_profiles', 'id')];

        return match ($this->section()) {
            'profiles' => [
                'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('pricing_method', 'custom_curtain'), Rule::unique('curtain_pricing_profiles', 'product_id')->ignore($id)],
                'inversion_height_limit_cm' => $cm,
                'inversion_margin_cm' => ['required', 'integer', 'min:0', 'max:10000'],
                'cut_margin_cm' => ['required', 'integer', 'min:0', 'max:10000'],
                'useful_part_width_cm' => $cm,
                'max_single_rod_cm' => $cm,
                'long_rod_segments' => $cm,
                'is_active' => $active,
            ],
            'fabrics' => ['name' => [...$name, Rule::unique('fabrics', 'name')->ignore($id)], 'is_active' => $active],
            'linings' => ['name' => [...$name, Rule::unique('linings', 'name')->ignore($id)], 'is_active' => $active],
            'materials' => [
                'curtain_pricing_profile_id' => $profile,
                'fabric_id' => ['required', 'integer', Rule::exists('fabrics', 'id')],
                'lining_id' => ['nullable', 'integer', Rule::exists('linings', 'id')],
                'price_per_meter' => $money,
                'is_active' => $active,
            ],
            'pleats' => [
                'curtain_pricing_profile_id' => $profile,
                'name' => $name,
                'inversion_multiplier' => $cm,
                'is_default' => $active,
                'is_active' => $active,
            ],
            'parts' => [
                'pleat_option_id' => ['required', 'integer', Rule::exists('pleat_options', 'id')],
                'min_width_cm' => $cm,
                'max_width_cm' => [...$cm, 'gte:min_width_cm'],
                'parts' => $cm,
                'is_active' => $active,
            ],
            'rods' => ['curtain_pricing_profile_id' => $profile, 'name' => $name, 'is_active' => $active],
            'rod-prices' => [
                'rod_option_id' => ['required', 'integer', Rule::exists('rod_options', 'id')],
                'length_cm' => [...$cm, Rule::unique('rod_prices', 'length_cm')->where('rod_option_id', $this->input('rod_option_id'))->ignore($id)],
                'price' => $money,
                'is_selectable' => $active,
            ],
            'installations' => [
                'curtain_pricing_profile_id' => $profile,
                'min_width_cm' => $cm,
                'max_width_cm' => [...$cm, 'gte:min_width_cm'],
                'min_height_cm' => $cm,
                'max_height_cm' => [...$cm, 'gte:min_height_cm'],
                'price' => $money,
                'is_active' => $active,
            ],
            default => abort(404),
        };
    }

    /** @return array<int, callable> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $id = (int) $this->route('record');

            if ($this->section() === 'materials') {
                $duplicate = MaterialCombination::query()
                    ->where('curtain_pricing_profile_id', $this->integer('curtain_pricing_profile_id'))
                    ->where('fabric_id', $this->integer('fabric_id'))
                    ->where('lining_id', $this->input('lining_id') ?: null)
                    ->when($id, fn ($query) => $query->where('id', '!=', $id))
                    ->exists();

                if ($duplicate) {
                    $validator->errors()->add('fabric_id', 'Esta combinação de materiais já está cadastrada neste perfil.');
                }
            }

            if ($this->section() === 'pleats' && $this->boolean('is_default') && $this->boolean('is_active')) {
                $duplicate = PleatOption::query()
                    ->where('curtain_pricing_profile_id', $this->integer('curtain_pricing_profile_id'))
                    ->where('is_default', true)->where('is_active', true)
                    ->when($id, fn ($query) => $query->where('id', '!=', $id))
                    ->exists();

                if ($duplicate) {
                    $validator->errors()->add('is_default', 'Já existe uma opção padrão ativa neste perfil.');
                }
            }

            if (! $this->boolean('is_active')) {
                return;
            }

            if ($this->section() === 'parts') {
                $overlap = PartRule::query()
                    ->where('pleat_option_id', $this->integer('pleat_option_id'))
                    ->where('is_active', true)
                    ->where('min_width_cm', '<=', $this->integer('max_width_cm'))
                    ->where('max_width_cm', '>=', $this->integer('min_width_cm'))
                    ->when($id, fn ($query) => $query->where('id', '!=', $id))
                    ->exists();

                if ($overlap) {
                    $validator->errors()->add('min_width_cm', 'Esta faixa de partes se sobrepõe a outra faixa ativa.');
                }
            }

            if ($this->section() === 'installations') {
                $overlap = InstallationRule::query()
                    ->where('curtain_pricing_profile_id', $this->integer('curtain_pricing_profile_id'))
                    ->where('is_active', true)
                    ->where('min_width_cm', '<=', $this->integer('max_width_cm'))
                    ->where('max_width_cm', '>=', $this->integer('min_width_cm'))
                    ->where('min_height_cm', '<=', $this->integer('max_height_cm'))
                    ->where('max_height_cm', '>=', $this->integer('min_height_cm'))
                    ->when($id, fn ($query) => $query->where('id', '!=', $id))
                    ->exists();

                if ($overlap) {
                    $validator->errors()->add('min_width_cm', 'Esta faixa de instalação se sobrepõe a outra faixa ativa.');
                }
            }
        }];
    }

    /** @return array<string, mixed> */
    public function attributesForStorage(): array
    {
        $attributes = $this->safe()->except(['price', 'price_per_meter']);

        if ($this->section() === 'materials') {
            $attributes['price_per_meter_cents'] = $this->moneyToCents((string) $this->validated('price_per_meter'));
        }

        if (in_array($this->section(), ['rod-prices', 'installations'], true)) {
            $attributes['price_cents'] = $this->moneyToCents((string) $this->validated('price'));
        }

        return $attributes;
    }

    private function moneyToCents(string $value): int
    {
        [$reais, $centavos] = array_pad(explode('.', $value, 2), 2, '');

        return ((int) $reais * 100) + (int) str_pad($centavos, 2, '0');
    }

    private function section(): string
    {
        return (string) $this->route('section');
    }
}
