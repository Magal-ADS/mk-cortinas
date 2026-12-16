<?php

namespace Tests\Feature;

use App\Enums\PricingMethod;
use App\Models\CurtainPricingProfile;
use App\Models\Fabric;
use App\Models\InstallationRule;
use App\Models\MaterialCombination;
use App\Models\PleatOption;
use App\Models\Product;
use App\Models\RodOption;
use App\Models\RodPrice;
use App\Support\CurtainQuoteCalculator;
use Database\Seeders\ConfirmedCurtainSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfirmedCurtainSettingsSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_confirmed_settings_are_loaded_into_an_inactive_product(): void
    {
        $this->seed(ConfirmedCurtainSettingsSeeder::class);

        $product = Product::query()->where('slug', 'ilhos-tradicional-varao-simples')->sole();
        $profile = CurtainPricingProfile::query()->where('product_id', $product->id)->sole();
        $material = MaterialCombination::query()->where('curtain_pricing_profile_id', $profile->id)->sole();
        $pleat = PleatOption::query()->where('curtain_pricing_profile_id', $profile->id)->where('inversion_multiplier', 2)->sole();
        $rod = RodOption::query()->where('curtain_pricing_profile_id', $profile->id)->sole();

        $this->assertSame(PricingMethod::CustomCurtain, $product->pricing_method);
        $this->assertFalse($product->is_active);
        $this->assertSame(0, $product->colors()->count());
        $this->assertSame(12500, $material->price_per_meter_cents);
        $this->assertSame(8, $rod->prices()->count());
        $this->assertFalse(RodPrice::query()->where('rod_option_id', $rod->id)->where('length_cm', 350)->sole()->is_selectable);
        $this->assertSame(16, $profile->installationRules()->count());
        $this->assertDatabaseHas('installation_rules', ['curtain_pricing_profile_id' => $profile->id, 'min_width_cm' => 200, 'min_height_cm' => 300, 'price_cents' => 10000, 'is_active' => true]);
        $this->assertDatabaseHas('installation_rules', ['curtain_pricing_profile_id' => $profile->id, 'min_width_cm' => 300, 'min_height_cm' => 300, 'price_cents' => 10000]);
        $this->assertDatabaseHas('installation_rules', ['curtain_pricing_profile_id' => $profile->id, 'min_width_cm' => 200, 'min_height_cm' => 320, 'price_cents' => 11000, 'is_active' => true]);
        $this->assertDatabaseHas('installation_rules', ['curtain_pricing_profile_id' => $profile->id, 'min_width_cm' => 300, 'min_height_cm' => 350, 'price_cents' => 12000, 'is_active' => true]);
        $this->assertDatabaseHas('installation_rules', ['curtain_pricing_profile_id' => $profile->id, 'min_width_cm' => 300, 'min_height_cm' => 550, 'price_cents' => 25000, 'is_active' => true]);
        $this->assertDatabaseHas('installation_rules', ['curtain_pricing_profile_id' => $profile->id, 'min_width_cm' => 200, 'min_height_cm' => 310, 'price_cents' => 10000]);
        $this->assertDatabaseHas('installation_rules', ['curtain_pricing_profile_id' => $profile->id, 'min_width_cm' => 500, 'min_height_cm' => 500, 'price_cents' => 45000]);
        $this->assertDatabaseCount('part_rules', 0);

        $quote = app(CurtainQuoteCalculator::class)->calculate($product, 200, 260, $material->id, $pleat->id, $rod->id);
        $this->assertSame('ready', $quote['status']);
        $this->assertSame(71000, $quote['total_cents']);
        $this->assertSame('manual_review', app(CurtainQuoteCalculator::class)->calculate($product, 200, 300, $material->id, $pleat->id, $rod->id)['status']);
        $this->get(route('home'))->assertOk()->assertDontSee($product->name);
    }

    public function test_reloading_confirmed_settings_preserves_admin_edits(): void
    {
        $this->seed(ConfirmedCurtainSettingsSeeder::class);
        Fabric::query()->where('name', 'Linho')->sole()->update(['is_active' => false]);
        RodPrice::query()->where('length_cm', 200)->sole()->update(['price_cents' => 8500]);
        InstallationRule::query()->where('min_width_cm', 200)->where('min_height_cm', 320)->sole()->update(['price_cents' => 11500, 'is_active' => false]);

        $this->seed(ConfirmedCurtainSettingsSeeder::class);

        $this->assertFalse(Fabric::query()->where('name', 'Linho')->sole()->is_active);
        $this->assertSame(8500, RodPrice::query()->where('length_cm', 200)->sole()->price_cents);
        $this->assertDatabaseHas('installation_rules', ['min_width_cm' => 200, 'min_height_cm' => 320, 'price_cents' => 11500, 'is_active' => false]);
        $this->assertDatabaseCount('curtain_pricing_profiles', 1);
        $this->assertDatabaseCount('material_combinations', 1);
        $this->assertDatabaseCount('rod_prices', 8);
        $this->assertDatabaseCount('installation_rules', 16);
    }
}
