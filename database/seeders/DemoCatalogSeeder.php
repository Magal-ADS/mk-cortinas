<?php

namespace Database\Seeders;

use App\Enums\PricingMethod;
use App\Models\CurtainModel;
use App\Models\Product;
use App\Models\ProductColor;
use Illuminate\Database\Seeder;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $model = CurtainModel::firstOrCreate(
            ['slug' => 'modelo-demonstracao'],
            [
                'name' => 'Modelo de demonstração',
                'description' => 'Exemplo para testar a experiência de orçamento.',
                'is_active' => true,
            ],
        );

        $product = Product::firstOrCreate(
            ['slug' => 'cortina-demonstracao'],
            [
                'curtain_model_id' => $model->id,
                'name' => 'Cortina de demonstração',
                'description' => 'Produto fictício para testar medidas, cores e valores. Fotos e catálogo reais serão cadastrados depois.',
                'is_active' => true,
                'pricing_method' => PricingMethod::SquareMeter,
                'unit_price_cents' => 42500,
                'min_width_cm' => 80,
                'max_width_cm' => 500,
                'min_height_cm' => 100,
                'max_height_cm' => 400,
                'installation_price_cents' => 15000,
                'technical_visit_price_cents' => 5000,
            ],
        );

        foreach ([['Branco', '#FFFFFF'], ['Areia', '#D8C7AA'], ['Cinza', '#9CA3AF']] as [$name, $hexColor]) {
            ProductColor::firstOrCreate(
                ['product_id' => $product->id, 'name' => $name],
                ['hex_color' => $hexColor, 'is_active' => true],
            );
        }
    }
}
