<?php

namespace Tests\Feature;

use App\Enums\PricingMethod;
use App\Models\CurtainPricingProfile;
use App\Models\Fabric;
use App\Models\InstallationRule;
use App\Models\MaterialCombination;
use App\Models\PartRule;
use App\Models\PleatOption;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\RodOption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCommercialSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_manage_commercial_tables(): void
    {
        $this->get(route('admin.commercial.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())
            ->get(route('admin.commercial.index'))
            ->assertForbidden();
        $this->post(route('admin.commercial.store', 'fabrics'), ['name' => 'Linho'])
            ->assertForbidden();
    }

    public function test_admin_can_configure_a_validated_quote_through_the_panel(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $product = Product::factory()->create(['pricing_method' => PricingMethod::CustomCurtain]);
        $color = ProductColor::factory()->for($product)->create();

        $this->save('profiles', [
            'product_id' => $product->id,
            'inversion_height_limit_cm' => 260,
            'inversion_margin_cm' => 40,
            'cut_margin_cm' => 60,
            'useful_part_width_cm' => 290,
            'max_single_rod_cm' => 400,
            'long_rod_segments' => 2,
            'is_active' => '1',
        ]);
        $profile = CurtainPricingProfile::query()->sole();

        $this->save('fabrics', ['name' => 'Linho', 'is_active' => '1']);
        $this->save('linings', ['name' => 'Microfibra', 'is_active' => '1']);
        $this->save('materials', [
            'curtain_pricing_profile_id' => $profile->id,
            'fabric_id' => Fabric::query()->sole()->id,
            'lining_id' => 1,
            'price_per_meter' => '125.00',
            'is_active' => '1',
        ]);
        $this->save('pleats', [
            'curtain_pricing_profile_id' => $profile->id,
            'name' => 'Padrão',
            'inversion_multiplier' => 2,
            'is_default' => '1',
            'is_active' => '1',
        ]);
        $pleat = PleatOption::query()->sole();
        $this->save('parts', ['pleat_option_id' => $pleat->id, 'min_width_cm' => 200, 'max_width_cm' => 200, 'parts' => 2, 'is_active' => '1']);
        $this->save('rods', ['curtain_pricing_profile_id' => $profile->id, 'name' => 'Cromado 28 mm', 'is_active' => '1']);
        $rod = RodOption::query()->sole();
        $this->save('rod-prices', ['rod_option_id' => $rod->id, 'length_cm' => 200, 'price' => '80.00', 'is_selectable' => '1']);
        $this->save('installations', [
            'curtain_pricing_profile_id' => $profile->id,
            'min_width_cm' => 200,
            'max_width_cm' => 200,
            'min_height_cm' => 260,
            'max_height_cm' => 260,
            'price' => '80.00',
            'is_active' => '1',
        ]);

        $this->assertSame(12500, MaterialCombination::query()->sole()->price_per_meter_cents);
        $this->assertSame(8000, InstallationRule::query()->sole()->price_cents);
        $this->get(route('admin.commercial.index', 'installations'))->assertOk()->assertSee('Faixas de instalação');
        $this->postJson(route('quotes.calculate', $product), [
            'color_id' => $color->id,
            'width_cm' => 200,
            'height_cm' => 260,
            'material_combination_id' => MaterialCombination::query()->sole()->id,
            'pleat_option_id' => $pleat->id,
            'rod_option_id' => $rod->id,
        ])->assertOk()->assertJsonPath('total', 'R$ 710,00')->assertDontSee('installation_cents');

        $fabric = Fabric::query()->sole();
        $this->put(route('admin.commercial.update', ['fabrics', $fabric->id]), ['name' => 'Linho'])
            ->assertRedirect(route('admin.commercial.index', 'fabrics'));
        $this->assertFalse($fabric->fresh()->is_active);
        $this->get(route('products.show', $product))->assertOk()->assertDontSee('Linho');
    }

    public function test_overlapping_active_ranges_and_invalid_money_are_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $product = Product::factory()->create(['pricing_method' => PricingMethod::CustomCurtain]);
        $profile = CurtainPricingProfile::query()->create([
            'product_id' => $product->id,
            'inversion_height_limit_cm' => 260,
            'inversion_margin_cm' => 40,
            'cut_margin_cm' => 60,
            'useful_part_width_cm' => 290,
            'max_single_rod_cm' => 400,
            'long_rod_segments' => 2,
            'is_active' => true,
        ]);
        $pleat = PleatOption::query()->create(['curtain_pricing_profile_id' => $profile->id, 'name' => 'Padrão', 'inversion_multiplier' => 2]);
        $this->save('parts', ['pleat_option_id' => $pleat->id, 'min_width_cm' => 200, 'max_width_cm' => 250, 'parts' => 2, 'is_active' => '1']);
        $this->post(route('admin.commercial.store', 'parts'), [
            'pleat_option_id' => $pleat->id, 'min_width_cm' => 250, 'max_width_cm' => 300, 'parts' => 3, 'is_active' => '1',
        ])->assertSessionHasErrors('min_width_cm');
        $this->assertSame(1, PartRule::query()->count());

        $input = ['curtain_pricing_profile_id' => $profile->id, 'min_width_cm' => 200, 'max_width_cm' => 200, 'min_height_cm' => 260, 'max_height_cm' => 300, 'price' => '80.00', 'is_active' => '1'];
        $this->save('installations', $input);
        $this->post(route('admin.commercial.store', 'installations'), [
            ...$input, 'min_height_cm' => 300, 'max_height_cm' => 320,
        ])->assertSessionHasErrors('min_width_cm');
        $this->post(route('admin.commercial.store', 'installations'), [
            ...$input, 'min_height_cm' => 301, 'max_height_cm' => 320, 'price' => '80.999',
        ])->assertSessionHasErrors('price');
        $this->assertSame(1, InstallationRule::query()->count());

        $rule = InstallationRule::query()->sole();
        $this->put(route('admin.commercial.update', ['installations', $rule->id]), [...$input, 'price' => '90.50'])
            ->assertRedirect(route('admin.commercial.index', 'installations'));
        $this->assertSame(9050, $rule->fresh()->price_cents);
    }

    public function test_duplicate_material_and_default_pleat_are_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $product = Product::factory()->create(['pricing_method' => PricingMethod::CustomCurtain]);
        $profile = CurtainPricingProfile::query()->create([
            'product_id' => $product->id,
            'inversion_height_limit_cm' => 260,
            'inversion_margin_cm' => 40,
            'cut_margin_cm' => 60,
            'useful_part_width_cm' => 290,
            'max_single_rod_cm' => 400,
            'long_rod_segments' => 2,
            'is_active' => true,
        ]);
        $fabric = Fabric::query()->create(['name' => 'Linho']);
        $material = ['curtain_pricing_profile_id' => $profile->id, 'fabric_id' => $fabric->id, 'lining_id' => '', 'price_per_meter' => '125.00', 'is_active' => '1'];
        $this->save('materials', $material);
        $this->post(route('admin.commercial.store', 'materials'), $material)->assertSessionHasErrors('fabric_id');
        $this->assertSame(1, MaterialCombination::query()->count());

        $pleat = ['curtain_pricing_profile_id' => $profile->id, 'name' => 'Padrão', 'inversion_multiplier' => 2, 'is_default' => '1', 'is_active' => '1'];
        $this->save('pleats', $pleat);
        $this->post(route('admin.commercial.store', 'pleats'), [...$pleat, 'name' => 'Extra', 'inversion_multiplier' => 3])
            ->assertSessionHasErrors('is_default');
        $this->assertSame(1, PleatOption::query()->count());
    }

    /** @param array<string, mixed> $input */
    private function save(string $section, array $input): void
    {
        $this->post(route('admin.commercial.store', $section), $input)
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.commercial.index', $section));
    }
}
