<?php

namespace Tests\Feature;

use App\Models\CurtainModel;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_administrators_can_open_catalog_management(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_administrator_can_create_and_deactivate_a_model(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.models.store'), [
            'name' => 'Wave Elegance',
            'description' => 'Tecido leve',
            'is_active' => '1',
        ])->assertRedirect();

        $model = CurtainModel::query()->where('slug', 'wave-elegance')->firstOrFail();
        $this->assertTrue($model->is_active);

        $this->actingAs($admin)->put(route('admin.models.update', $model), [
            'name' => 'Wave Elegance',
            'slug' => 'wave-elegance',
            'description' => 'Nova descrição',
        ])->assertRedirect(route('admin.models.edit', $model));

        $this->assertFalse($model->fresh()->is_active);
        $this->assertSame('Nova descrição', $model->fresh()->description);
    }

    public function test_administrator_can_create_product_with_validated_price_and_measurements(): void
    {
        $admin = User::factory()->admin()->create();
        $model = CurtainModel::factory()->create();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'curtain_model_id' => $model->id,
            'name' => 'Cortina Linho',
            'description' => 'Feita sob medida',
            'pricing_method' => 'square_meter',
            'unit_price' => '850.25',
            'min_width_cm' => 80,
            'max_width_cm' => 500,
            'min_height_cm' => 100,
            'max_height_cm' => 400,
        ])->assertRedirect();

        $product = Product::query()->where('slug', 'cortina-linho')->firstOrFail();
        $this->assertSame(85025, $product->unit_price_cents);
        $this->assertFalse($product->is_active);
        $this->assertSame($model->id, $product->curtain_model_id);
    }

    public function test_invalid_price_and_inverted_measurements_are_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $model = CurtainModel::factory()->create();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'curtain_model_id' => $model->id,
            'name' => 'Cortina inválida',
            'pricing_method' => 'fixed',
            'unit_price' => '100.999',
            'min_width_cm' => 500,
            'max_width_cm' => 80,
            'min_height_cm' => 400,
            'max_height_cm' => 100,
        ])->assertSessionHasErrors(['unit_price', 'max_width_cm', 'max_height_cm']);

        $this->assertDatabaseMissing('products', ['name' => 'Cortina inválida']);
    }

    public function test_service_prices_saved_in_admin_change_quote_and_can_be_cleared(): void
    {
        $admin = User::factory()->admin()->create();
        $model = CurtainModel::factory()->create();
        $input = [
            'curtain_model_id' => $model->id,
            'name' => 'Cortina com serviços',
            'pricing_method' => 'fixed',
            'unit_price' => '850.00',
            'installation_price' => '150.50',
            'technical_visit_price' => '0',
            'min_width_cm' => 80,
            'max_width_cm' => 500,
            'min_height_cm' => 100,
            'max_height_cm' => 400,
            'is_active' => '1',
        ];

        $this->actingAs($admin)->post(route('admin.products.store'), $input)->assertRedirect();

        $product = Product::query()->where('slug', 'cortina-com-servicos')->firstOrFail();
        $color = ProductColor::factory()->for($product)->create();
        $this->assertSame(15050, $product->installation_price_cents);
        $this->assertSame(0, $product->technical_visit_price_cents);

        $quoteInput = [
            'color_id' => $color->id,
            'width_cm' => 200,
            'height_cm' => 150,
            'include_installation' => true,
            'include_technical_visit' => true,
        ];

        $this->postJson(route('quotes.calculate', $product), $quoteInput)
            ->assertOk()
            ->assertJsonPath('items.1.amount_cents', 15050)
            ->assertJsonPath('items.2.amount_cents', 0)
            ->assertJsonPath('total_cents', 100050);

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            ...$input,
            'installation_price' => '',
            'technical_visit_price' => '',
        ])->assertRedirect();

        $product->refresh();
        $this->assertNull($product->installation_price_cents);
        $this->assertNull($product->technical_visit_price_cents);
        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertDontSee('Incluir instalação na simulação')
            ->assertDontSee('Incluir visita técnica na simulação');
        $this->postJson(route('quotes.calculate', $product), $quoteInput)
            ->assertOk()
            ->assertJsonPath('total_cents', 85000)
            ->assertJsonCount(1, 'items');
    }

    public function test_invalid_service_price_does_not_change_product(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'curtain_model_id' => $product->curtain_model_id,
            'name' => $product->name,
            'pricing_method' => 'fixed',
            'unit_price' => '100.00',
            'installation_price' => '10.999',
            'technical_visit_price' => '-5',
            'min_width_cm' => 80,
            'max_width_cm' => 500,
            'min_height_cm' => 100,
            'max_height_cm' => 400,
            'is_active' => '1',
        ])->assertSessionHasErrors(['installation_price', 'technical_visit_price']);

        $this->assertSame(15000, $product->fresh()->installation_price_cents);
        $this->assertSame(5000, $product->fresh()->technical_visit_price_cents);
    }

    public function test_administrator_can_edit_product_and_deactivate_it_in_the_storefront(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['name' => 'Cortina Original']);
        ProductColor::factory()->for($product)->create();

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'curtain_model_id' => $product->curtain_model_id,
            'name' => 'Cortina Renovada',
            'slug' => 'cortina-renovada',
            'description' => 'Nova descrição',
            'pricing_method' => 'fixed',
            'unit_price' => '99.90',
            'min_width_cm' => 100,
            'max_width_cm' => 300,
            'min_height_cm' => 100,
            'max_height_cm' => 300,
        ])->assertRedirect();

        $product->refresh();
        $this->assertSame('cortina-renovada', $product->slug);
        $this->assertSame(9990, $product->unit_price_cents);
        $this->assertFalse($product->is_active);
        $this->get(route('home'))->assertDontSee('Cortina Renovada');
        $this->get(route('products.show', $product))->assertNotFound();
    }

    public function test_admin_catalog_forms_render_existing_records(): void
    {
        $admin = User::factory()->admin()->create();
        $model = CurtainModel::factory()->create(['name' => 'Modelo Romano']);
        $product = Product::factory()->for($model, 'curtainModel')->create(['name' => 'Cortina Romana']);
        ProductColor::factory()->for($product)->create(['name' => 'Branco']);

        $this->actingAs($admin)->get(route('admin.models.index'))->assertOk()->assertSee('Modelo Romano');
        $this->get(route('admin.models.edit', $model))->assertOk()->assertSee('Modelo Romano');
        $this->get(route('admin.products.index'))->assertOk()->assertSee('Cortina Romana');
        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee('Branco');
    }

    public function test_storefront_starts_with_measurements_inside_product_limits(): void
    {
        $product = Product::factory()->create([
            'min_width_cm' => 400,
            'max_width_cm' => 500,
            'min_height_cm' => 250,
            'max_height_cm' => 400,
        ]);
        ProductColor::factory()->for($product)->create();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('value="400"', false)
            ->assertSee('value="250"', false);
    }

    public function test_active_product_appears_only_with_an_active_color_and_model(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['name' => 'Cortina Especial']);

        $this->get(route('home'))->assertDontSee('Cortina Especial');

        $this->actingAs($admin)->post(route('admin.products.colors.store', $product), [
            'name' => 'Marfim',
            'hex_color' => '#f3e4d0',
            'is_active' => '1',
        ])->assertRedirect(route('admin.products.edit', $product));

        $this->get(route('home'))->assertSee('Cortina Especial');

        $color = $product->colors()->firstOrFail();
        $this->actingAs($admin)->put(route('admin.products.colors.update', [$product, $color]), [
            'name' => 'Marfim',
            'hex_color' => '#f3e4d0',
        ])->assertRedirect();

        $this->get(route('home'))->assertDontSee('Cortina Especial');
        $this->get(route('products.show', $product))->assertNotFound();
    }

    public function test_color_from_another_product_cannot_be_edited(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();
        $otherProduct = Product::factory()->create();
        $color = ProductColor::factory()->for($otherProduct)->create();

        $this->actingAs($admin)->put(route('admin.products.colors.update', [$product, $color]), [
            'name' => 'Invasão',
            'hex_color' => '#ffffff',
            'is_active' => '1',
        ])->assertNotFound();

        $this->assertSame($color->name, $color->fresh()->name);
    }

    public function test_administrator_can_upload_feature_and_remove_product_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();
        ProductColor::factory()->for($product)->create();

        $this->actingAs($admin)->post(route('admin.products.images.store', $product), [
            'images' => [UploadedFile::fake()->image('sala.jpg'), UploadedFile::fake()->image('quarto.png')],
        ])->assertRedirect(route('admin.products.edit', $product));

        $images = $product->images()->get();
        $this->assertCount(2, $images);
        Storage::disk('public')->assertExists($images->pluck('path')->all());
        $this->get(route('home'))->assertSee('storage/'.$images->first()->path);

        $this->actingAs($admin)->patch(route('admin.products.images.update', [$product, $images->last()]))->assertRedirect();
        $this->assertDatabaseHas('product_images', ['id' => $images->first()->id, 'position' => 1]);
        $this->assertDatabaseHas('product_images', ['id' => $images->last()->id, 'position' => 0]);
        $this->assertSame($images->last()->id, $product->fresh()->images->first()->id);

        $this->actingAs($admin)->delete(route('admin.products.images.destroy', [$product, $images->first()]))->assertRedirect();
        Storage::disk('public')->assertMissing($images->first()->path);
        $this->assertDatabaseMissing('product_images', ['id' => $images->first()->id]);
    }

    public function test_invalid_upload_is_rejected_without_file_or_record(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)->post(route('admin.products.images.store', $product), [
            'images' => [UploadedFile::fake()->create('script.svg', 1, 'image/svg+xml')],
        ])->assertSessionHasErrors('images.0');

        $this->assertDatabaseCount('product_images', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_image_from_another_product_cannot_be_removed(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();
        $otherProduct = Product::factory()->create();
        $image = ProductImage::factory()->for($otherProduct)->create();
        Storage::disk('public')->put($image->path, 'photo');

        $this->actingAs($admin)
            ->delete(route('admin.products.images.destroy', [$product, $image]))
            ->assertNotFound();

        Storage::disk('public')->assertExists($image->path);
        $this->assertDatabaseHas('product_images', ['id' => $image->id]);
    }
}
