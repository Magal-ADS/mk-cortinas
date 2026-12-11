<?php

namespace Tests\Feature;

use App\Enums\PricingMethod;
use App\Models\Product;
use App\Models\ProductColor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductQuoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_lists_only_available_products(): void
    {
        $available = Product::factory()->create(['name' => 'Cortina disponível']);
        ProductColor::factory()->for($available)->create();
        Product::factory()->create(['name' => 'Cortina inativa', 'is_active' => false]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($available->name)
            ->assertDontSee('Cortina inativa');
    }

    public function test_quote_discriminates_product_and_selected_services(): void
    {
        $product = Product::factory()->create();
        $color = ProductColor::factory()->for($product)->create(['name' => 'Branco']);

        $this->postJson(route('quotes.calculate', $product), [
            'color_id' => $color->id,
            'width_cm' => 200,
            'height_cm' => 100,
            'include_installation' => true,
            'include_technical_visit' => true,
        ])->assertOk()
            ->assertJsonPath('items.0.amount_cents', 85000)
            ->assertJsonPath('items.0.details', '2,00 m² × R$ 425,00/m²')
            ->assertJsonPath('items.1.amount_cents', 15000)
            ->assertJsonPath('items.2.amount_cents', 5000)
            ->assertJsonPath('total_cents', 105000)
            ->assertJsonPath('total', 'R$ 1.050,00');
    }

    public function test_product_page_shows_measurement_options(): void
    {
        $product = Product::factory()->create(['name' => 'Cortina para testar']);
        ProductColor::factory()->for($product)->create(['name' => 'Areia']);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Cortina para testar')
            ->assertSee('Areia')
            ->assertSee('Largura (cm)');
    }

    public function test_fixed_price_does_not_change_with_measurements(): void
    {
        $product = Product::factory()->create([
            'pricing_method' => PricingMethod::Fixed,
            'unit_price_cents' => 79900,
        ]);
        $color = ProductColor::factory()->for($product)->create();

        $this->postJson(route('quotes.calculate', $product), [
            'color_id' => $color->id,
            'width_cm' => 280,
            'height_cm' => 180,
        ])->assertOk()->assertJsonPath('total_cents', 79900);
    }

    public function test_linear_meter_price_rounds_to_a_cent(): void
    {
        $product = Product::factory()->create([
            'pricing_method' => PricingMethod::LinearMeter,
            'unit_price_cents' => 19999,
        ]);
        $color = ProductColor::factory()->for($product)->create();

        $this->postJson(route('quotes.calculate', $product), [
            'color_id' => $color->id,
            'width_cm' => 125,
            'height_cm' => 180,
        ])->assertOk()->assertJsonPath('total_cents', 24999);
    }

    public function test_square_meter_price_rounds_to_a_cent(): void
    {
        $product = Product::factory()->create(['unit_price_cents' => 19999]);
        $color = ProductColor::factory()->for($product)->create();

        $this->postJson(route('quotes.calculate', $product), [
            'color_id' => $color->id,
            'width_cm' => 125,
            'height_cm' => 175,
        ])->assertOk()->assertJsonPath('total_cents', 43748);
    }

    public function test_unconfigured_services_do_not_add_a_charge(): void
    {
        $product = Product::factory()->create([
            'pricing_method' => PricingMethod::Fixed,
            'unit_price_cents' => 85000,
            'installation_price_cents' => null,
            'technical_visit_price_cents' => null,
        ]);
        $color = ProductColor::factory()->for($product)->create();

        $this->postJson(route('quotes.calculate', $product), [
            'color_id' => $color->id,
            'width_cm' => 200,
            'height_cm' => 100,
            'include_installation' => true,
            'include_technical_visit' => true,
        ])->assertOk()
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('total_cents', 85000);
    }

    public function test_quote_rejects_color_from_another_product(): void
    {
        $product = Product::factory()->create();
        $otherColor = ProductColor::factory()->create();

        $this->postJson(route('quotes.calculate', $product), [
            'color_id' => $otherColor->id,
            'width_cm' => 200,
            'height_cm' => 100,
        ])->assertUnprocessable()->assertJsonValidationErrors('color_id');
    }

    public function test_quote_rejects_inactive_color(): void
    {
        $product = Product::factory()->create();
        $color = ProductColor::factory()->for($product)->create(['is_active' => false]);

        $this->postJson(route('quotes.calculate', $product), [
            'color_id' => $color->id,
            'width_cm' => 200,
            'height_cm' => 100,
        ])->assertUnprocessable()->assertJsonValidationErrors('color_id');
    }

    public function test_quote_rejects_measurement_outside_the_product_limits(): void
    {
        $product = Product::factory()->create();
        $color = ProductColor::factory()->for($product)->create();

        $this->postJson(route('quotes.calculate', $product), [
            'color_id' => $color->id,
            'width_cm' => 501,
            'height_cm' => 100,
        ])->assertUnprocessable()->assertJsonValidationErrors('width_cm');
    }

    public function test_inactive_product_is_not_visible(): void
    {
        $product = Product::factory()->create(['is_active' => false]);

        $this->get(route('products.show', $product))->assertNotFound();
    }
}
