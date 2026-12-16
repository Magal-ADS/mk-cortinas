<?php

namespace Tests\Feature;

use App\Enums\PricingMethod;
use App\Models\CurtainPricingProfile;
use App\Models\Fabric;
use App\Models\Lining;
use App\Models\MaterialCombination;
use App\Models\PleatOption;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\RodOption;
use App\Models\RodPrice;
use App\Support\CurtainQuoteCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurtainPricingTest extends TestCase
{
    use RefreshDatabase;

    public function test_validated_quotes_hide_internal_installation_price(): void
    {
        [$product, $color, $material, $usual, , $rod, $profile] = $this->fixture();
        $usual->partRules()->create(['min_width_cm' => 200, 'max_width_cm' => 200, 'parts' => 2]);
        $this->installation($profile, 200, 260, 8000);
        $this->installation($profile, 200, 300, 10000);

        $this->postJson(route('quotes.calculate', $product), $this->input($color, $material, $usual, $rod, 200, 260))
            ->assertOk()->assertJsonPath('total', 'R$ 710,00')
            ->assertJsonPath('items.1.description', 'Instalação inclusa')
            ->assertDontSee('installation_cents')->assertDontSee('8000');

        $this->postJson(route('quotes.calculate', $product), $this->input($color, $material, $usual, $rod, 200, 300))
            ->assertOk()->assertJsonPath('total', 'R$ 1.080,00')
            ->assertDontSee('installation_cents')->assertDontSee('10000');
    }

    public function test_height_limit_multipliers_margins_and_parts(): void
    {
        [$product, , $material, $usual, $extra, $rod, $profile] = $this->fixture();
        $this->installation($profile, 200, 260, 8000);
        $this->installation($profile, 200, 261, 0);
        $this->installation($profile, 280, 300, 0);
        $usual->partRules()->create(['min_width_cm' => 200, 'max_width_cm' => 200, 'parts' => 2]);
        $usual->partRules()->create(['min_width_cm' => 280, 'max_width_cm' => 280, 'parts' => 2]);
        $extra->partRules()->create(['min_width_cm' => 280, 'max_width_cm' => 280, 'parts' => 3]);
        $calculator = app(CurtainQuoteCalculator::class);

        $this->assertSame(440, $calculator->calculate($product, 200, 260, $material->id, $usual->id, $rod->id)['consumption_cm']);
        $this->assertSame(640, $calculator->calculate($product, 200, 260, $material->id, $extra->id, $rod->id)['consumption_cm']);
        $this->assertSame(642, $calculator->calculate($product, 200, 261, $material->id, $usual->id, $rod->id)['consumption_cm']);
        $usualWithoutInversion = $calculator->calculate($product, 280, 300, $material->id, $usual->id, $rod->id);
        $extraWithoutInversion = $calculator->calculate($product, 280, 300, $material->id, $extra->id, $rod->id);
        $this->assertSame(720, $usualWithoutInversion['consumption_cm']);
        $this->assertSame(1080, $extraWithoutInversion['consumption_cm']);
        $this->assertSame(580, $usualWithoutInversion['available_pleat_width_cm']);
        $this->assertSame(870, $extraWithoutInversion['available_pleat_width_cm']);
    }

    public function test_rod_rounding_keeps_original_fabric_width_and_splits_above_four_meters(): void
    {
        [$product, , $material, $usual, , $rod, $profile] = $this->fixture();
        $this->installation($profile, 280, 260, 0);
        $this->installation($profile, 500, 260, 0);
        $calculator = app(CurtainQuoteCalculator::class);

        $intermediate = $calculator->calculate($product, 280, 260, $material->id, $usual->id, $rod->id);
        $long = $calculator->calculate($product, 500, 260, $material->id, $usual->id, $rod->id);

        $this->assertSame(600, $intermediate['consumption_cm']);
        $this->assertSame(300, $intermediate['rod_length_cm']);
        $this->assertSame(10000, $intermediate['rod_cents']);
        $this->assertSame(2, $long['rod_segments']);
        $this->assertSame(250, $long['rod_length_cm']);
        $this->assertSame(18000, $long['rod_cents']);
    }

    public function test_missing_or_conflicting_installation_requires_manual_review(): void
    {
        [$product, $color, $material, $usual, , $rod, $profile] = $this->fixture();
        $input = $this->input($color, $material, $usual, $rod, 200, 260);
        $this->postJson(route('quotes.calculate', $product), $input)
            ->assertOk()->assertJsonPath('status', 'manual_review')->assertJsonPath('total', null)
            ->assertDontSee('reasons')->assertDontSee('installation_missing');

        $this->installation($profile, 200, 260, 8000);
        $this->installation($profile, 200, 260, 9000);
        $this->postJson(route('quotes.calculate', $product), $input)
            ->assertOk()->assertJsonPath('status', 'manual_review')->assertJsonPath('total', null);
    }

    public function test_unconfigured_product_and_missing_part_or_rod_price_never_become_zero(): void
    {
        $unconfigured = Product::factory()->create(['pricing_method' => PricingMethod::CustomCurtain]);
        $color = ProductColor::factory()->for($unconfigured)->create();

        $this->get(route('products.show', $unconfigured))
            ->assertOk()->assertSee('Selecione ou peça confirmação à loja');

        $this->postJson(route('quotes.calculate', $unconfigured), ['color_id' => $color->id, 'width_cm' => 200, 'height_cm' => 260])
            ->assertOk()->assertJsonPath('status', 'manual_review')->assertJsonPath('total', null);

        [$product, $configuredColor, $material, $usual, , $rod, $profile] = $this->fixture();
        $this->installation($profile, 200, 300, 9000);
        $this->postJson(route('quotes.calculate', $product), $this->input($configuredColor, $material, $usual, $rod, 200, 300))
            ->assertOk()->assertJsonPath('status', 'manual_review')->assertJsonPath('total', null);

        $usual->partRules()->create(['min_width_cm' => 200, 'max_width_cm' => 200, 'parts' => 2]);
        $rod->prices()->delete();
        $this->postJson(route('quotes.calculate', $product), $this->input($configuredColor, $material, $usual, $rod, 200, 300))
            ->assertOk()->assertJsonPath('status', 'manual_review')->assertJsonPath('total', null);
    }

    private function fixture(): array
    {
        $product = Product::factory()->create(['pricing_method' => PricingMethod::CustomCurtain, 'min_width_cm' => 100, 'max_width_cm' => 600, 'min_height_cm' => 100, 'max_height_cm' => 600]);
        $color = ProductColor::factory()->for($product)->create();
        $profile = CurtainPricingProfile::create(['product_id' => $product->id, 'inversion_height_limit_cm' => 260, 'inversion_margin_cm' => 40, 'cut_margin_cm' => 60, 'useful_part_width_cm' => 290, 'max_single_rod_cm' => 400, 'long_rod_segments' => 2, 'is_active' => true]);
        $fabric = Fabric::create(['name' => 'Linho']);
        $lining = Lining::create(['name' => 'Microfibra']);
        $material = MaterialCombination::create(['curtain_pricing_profile_id' => $profile->id, 'fabric_id' => $fabric->id, 'lining_id' => $lining->id, 'price_per_meter_cents' => 12500]);
        $usual = PleatOption::create(['curtain_pricing_profile_id' => $profile->id, 'name' => 'Padrão', 'inversion_multiplier' => 2, 'is_default' => true]);
        $extra = PleatOption::create(['curtain_pricing_profile_id' => $profile->id, 'name' => 'Extra', 'inversion_multiplier' => 3]);
        $rod = RodOption::create(['curtain_pricing_profile_id' => $profile->id, 'name' => 'Cromado 28 mm']);
        foreach ([200 => 8000, 250 => 9000, 300 => 10000, 400 => 15000] as $length => $price) {
            RodPrice::create(['rod_option_id' => $rod->id, 'length_cm' => $length, 'price_cents' => $price]);
        }

        return [$product, $color, $material, $usual, $extra, $rod, $profile];
    }

    private function installation(CurtainPricingProfile $profile, int $width, int $height, int $price): void
    {
        $profile->installationRules()->create(['min_width_cm' => $width, 'max_width_cm' => $width, 'min_height_cm' => $height, 'max_height_cm' => $height, 'price_cents' => $price]);
    }

    private function input(ProductColor $color, MaterialCombination $material, PleatOption $pleat, RodOption $rod, int $width, int $height): array
    {
        return ['color_id' => $color->id, 'width_cm' => $width, 'height_cm' => $height, 'material_combination_id' => $material->id, 'pleat_option_id' => $pleat->id, 'rod_option_id' => $rod->id];
    }
}
