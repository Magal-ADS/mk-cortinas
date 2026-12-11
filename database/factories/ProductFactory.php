<?php

namespace Database\Factories;

use App\Enums\PricingMethod;
use App\Models\CurtainModel;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'curtain_model_id' => CurtainModel::factory(),
            'name' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->sentence(),
            'is_active' => true,
            'pricing_method' => PricingMethod::SquareMeter,
            'unit_price_cents' => 42500,
            'min_width_cm' => 80,
            'max_width_cm' => 500,
            'min_height_cm' => 100,
            'max_height_cm' => 400,
            'installation_price_cents' => 15000,
            'technical_visit_price_cents' => 5000,
        ];
    }
}
