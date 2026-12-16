<?php

namespace Tests\Feature;

use App\Models\MaterialCombination;
use App\Models\PartRule;
use App\Models\PleatOption;
use App\Models\Product;
use App\Models\RodOption;
use App\Models\User;
use Database\Seeders\ConfirmedCurtainSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminQuoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_open_and_calculate_internal_quotes(): void
    {
        $this->get(route('admin.quotes.index'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create());
        $this->get(route('admin.quotes.index'))->assertForbidden();
        $this->post(route('admin.quotes.calculate'), ['product_id' => 1])->assertForbidden();
    }

    public function test_admin_calculates_confirmed_quote_with_separate_internal_and_client_views(): void
    {
        $this->seed(ConfirmedCurtainSettingsSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $product = Product::query()->where('slug', 'ilhos-tradicional-varao-simples')->sole();
        $this->assertFalse($product->is_active);
        $this->assertSame(0, $product->colors()->count());
        $this->get(route('admin.quotes.index'))->assertOk()->assertSee($product->name)->assertSee('uso interno');

        $response = $this->post(route('admin.quotes.calculate'), $this->quoteInput($product, 200, 260))
            ->assertOk()
            ->assertSee('R$ 550,00')
            ->assertSee('R$ 80,00')
            ->assertSee('Total estimado: R$ 710,00')
            ->assertSee('Instalação inclusa');

        preg_match('/<div data-client-summary[^>]*>(.*?)<\/div>/s', $response->getContent(), $clientSummary);
        $this->assertArrayHasKey(1, $clientSummary);
        $this->assertStringNotContainsString('R$ 80,00', $clientSummary[1]);
        $this->assertStringNotContainsString('installation_cents', $clientSummary[1]);
    }

    public function test_internal_quote_uses_documented_part_suggestion_and_rejects_other_product_options(): void
    {
        $this->seed(ConfirmedCurtainSettingsSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $product = Product::query()->where('slug', 'ilhos-tradicional-varao-simples')->sole();
        $this->post(route('admin.quotes.calculate'), $this->quoteInput($product, 200, 300))
            ->assertOk()
            ->assertSee('quantidade de partes acima é uma sugestão')
            ->assertSee('Total estimado: R$ 1.080,00');

        $this->post(route('admin.quotes.calculate'), $this->quoteInput($product, 350, 400))
            ->assertOk()
            ->assertSee('200,00')
            ->assertSee('quantidade de partes acima é uma sugestão')
            ->assertSee('valor de instalação preenchido acima é uma sugestão')
            ->assertSee('Total estimado: R$ 1.500,00');

        $this->post(route('admin.quotes.calculate'), [...$this->quoteInput($product, 200, 260), 'material_combination_id' => 999])
            ->assertSessionHasErrors('material_combination_id');
    }

    public function test_admin_can_use_or_adjust_conservative_installation_suggestion_and_choose_parts(): void
    {
        $this->seed(ConfirmedCurtainSettingsSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $product = Product::query()->where('slug', 'ilhos-tradicional-varao-simples')->sole();

        $this->post(route('admin.quotes.calculate'), $this->quoteInput($product, 350, 400))
            ->assertOk()
            ->assertSee('Instalação</dt><dd>R$ 200,00', false)
            ->assertSee('Total estimado: R$ 1.500,00');

        $this->post(route('admin.quotes.calculate'), [...$this->quoteInput($product, 350, 400), 'installation_price' => '190,00'])
            ->assertOk()
            ->assertSee('Instalação</dt><dd>R$ 190,00', false)
            ->assertSee('Total estimado: R$ 1.490,00');

        $this->post(route('admin.quotes.calculate'), [...$this->quoteInput($product, 350, 400), 'parts_override' => 3])
            ->assertOk()
            ->assertSee('Partes: 3')
            ->assertSee('Total estimado: R$ 2.075,00');

        $this->post(route('admin.quotes.calculate'), $this->quoteInput($product, 350, 450))
            ->assertOk()
            ->assertSee('Instalação</dt><dd>R$ 180,00', false)
            ->assertSee('Total estimado: R$ 1.605,00');

        $this->post(route('admin.quotes.calculate'), $this->quoteInput($product, 300, 400))
            ->assertOk()
            ->assertSee('preço de instalação para 3,00 × 4,00 m')
            ->assertDontSee('Total estimado:');

        $this->post(route('admin.quotes.calculate'), $this->quoteInput($product, 300, 550))
            ->assertOk()
            ->assertSee('Partes: 2')
            ->assertSee('Instalação</dt><dd>R$ 250,00', false)
            ->assertSee('Total estimado: R$ 1.875,00');
    }

    public function test_configured_part_rule_takes_priority_over_internal_suggestion(): void
    {
        $this->seed(ConfirmedCurtainSettingsSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $product = Product::query()->where('slug', 'ilhos-tradicional-varao-simples')->sole();
        $pleat = $product->curtainPricingProfile->pleatOptions()->where('inversion_multiplier', 2)->sole();

        PartRule::create([
            'pleat_option_id' => $pleat->id,
            'min_width_cm' => 350,
            'max_width_cm' => 350,
            'parts' => 3,
            'is_active' => true,
        ]);

        $this->post(route('admin.quotes.calculate'), $this->quoteInput($product, 350, 400))
            ->assertOk()
            ->assertSee('Partes: 3')
            ->assertSee('Total estimado: R$ 2.075,00')
            ->assertDontSee('quantidade de partes acima é uma sugestão');
    }

    /** @return array<string, int> */
    private function quoteInput(Product $product, int $widthCm, int $heightCm): array
    {
        $profile = $product->curtainPricingProfile;

        return [
            'product_id' => $product->id,
            'width_cm' => $widthCm,
            'height_cm' => $heightCm,
            'material_combination_id' => MaterialCombination::query()->where('curtain_pricing_profile_id', $profile->id)->sole()->id,
            'pleat_option_id' => PleatOption::query()->where('curtain_pricing_profile_id', $profile->id)->where('inversion_multiplier', 2)->sole()->id,
            'rod_option_id' => RodOption::query()->where('curtain_pricing_profile_id', $profile->id)->sole()->id,
        ];
    }
}
