<?php

namespace Database\Seeders;

use App\Enums\PricingMethod;
use App\Models\CurtainModel;
use App\Models\CurtainPricingProfile;
use App\Models\Fabric;
use App\Models\InstallationRule;
use App\Models\Lining;
use App\Models\MaterialCombination;
use App\Models\PleatOption;
use App\Models\Product;
use App\Models\RodOption;
use App\Models\RodPrice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

class ConfirmedCurtainSettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $model = CurtainModel::firstOrCreate(
                ['slug' => 'ilhos-tradicional'],
                ['name' => 'Ilhós tradicional', 'description' => 'Modalidade de cortina sob medida em levantamento com a loja.', 'is_active' => true],
            );

            /** O preço base e os limites são campos técnicos do catálogo; este produto permanece inativo até a validação comercial. */
            $product = Product::firstOrCreate(
                ['slug' => 'ilhos-tradicional-varao-simples'],
                [
                    'curtain_model_id' => $model->id,
                    'name' => 'Cortina de ilhós tradicional — varão simples',
                    'description' => 'Cadastro interno de parâmetros confirmados. Definir catálogo, cores, fotos e limites comerciais antes de ativar.',
                    'is_active' => false,
                    'pricing_method' => PricingMethod::CustomCurtain,
                    'unit_price_cents' => 0,
                    'min_width_cm' => 200,
                    'max_width_cm' => 200,
                    'min_height_cm' => 260,
                    'max_height_cm' => 300,
                ],
            );

            if ($product->pricing_method !== PricingMethod::CustomCurtain) {
                throw new LogicException('O produto reservado para esta modalidade usa outro método de preço.');
            }

            $profile = CurtainPricingProfile::firstOrCreate(
                ['product_id' => $product->id],
                [
                    'inversion_height_limit_cm' => 260,
                    'inversion_margin_cm' => 40,
                    'cut_margin_cm' => 60,
                    'useful_part_width_cm' => 290,
                    'max_single_rod_cm' => 400,
                    'long_rod_segments' => 2,
                    'is_active' => true,
                ],
            );

            $fabric = Fabric::firstOrCreate(['name' => 'Linho'], ['is_active' => true]);
            $lining = Lining::firstOrCreate(['name' => 'Microfibra'], ['is_active' => true]);

            MaterialCombination::firstOrCreate(
                ['curtain_pricing_profile_id' => $profile->id, 'fabric_id' => $fabric->id, 'lining_id' => $lining->id],
                ['price_per_meter_cents' => 12500, 'is_active' => true],
            );

            PleatOption::firstOrCreate(
                ['curtain_pricing_profile_id' => $profile->id, 'inversion_multiplier' => 2],
                ['name' => 'Franzimento ×2 (nome provisório)', 'is_default' => true, 'is_active' => true],
            );
            PleatOption::firstOrCreate(
                ['curtain_pricing_profile_id' => $profile->id, 'inversion_multiplier' => 3],
                ['name' => 'Franzimento ×3 (nome provisório)', 'is_default' => false, 'is_active' => true],
            );

            $rod = RodOption::firstOrCreate(
                ['curtain_pricing_profile_id' => $profile->id, 'name' => 'Kit varão cromado 28 mm'],
                ['is_active' => true],
            );

            foreach ([150 => 6000, 175 => 7000, 200 => 8000, 225 => 9000, 250 => 9000, 300 => 10000, 350 => 15000, 400 => 15000] as $lengthCm => $priceCents) {
                RodPrice::firstOrCreate(
                    ['rod_option_id' => $rod->id, 'length_cm' => $lengthCm],
                    ['price_cents' => $priceCents, 'is_selectable' => $lengthCm !== 350],
                );
            }

            foreach ([
                [200, 260, 8000],
                [200, 290, 8000],
                [200, 300, 10000],
                [200, 310, 10000],
                [200, 320, 11000],
                [300, 290, 10000],
                [300, 300, 10000],
                [300, 350, 12000],
                [300, 550, 25000],
                [350, 300, 15000],
                [350, 450, 18000],
                [350, 600, 25000],
                [400, 300, 18000],
                [400, 500, 20000],
                [400, 600, 30000],
                [500, 500, 45000],
            ] as [$widthCm, $heightCm, $priceCents]) {
                InstallationRule::firstOrCreate(
                    [
                        'curtain_pricing_profile_id' => $profile->id,
                        'min_width_cm' => $widthCm,
                        'max_width_cm' => $widthCm,
                        'min_height_cm' => $heightCm,
                        'max_height_cm' => $heightCm,
                    ],
                    ['price_cents' => $priceCents, 'is_active' => true],
                );
            }
        });
    }
}
