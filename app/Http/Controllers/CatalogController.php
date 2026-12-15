<?php

namespace App\Http\Controllers;

use App\Enums\PricingMethod;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CatalogController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_active && $product->curtainModel->is_active && $product->colors()->where('is_active', true)->exists(), 404);

        $product->load(['colors' => fn (HasMany $query): HasMany => $query->where('is_active', true)->orderBy('name'), 'images']);

        if ($product->pricing_method === PricingMethod::CustomCurtain) {
            $product->load([
                'curtainPricingProfile.materialCombinations' => fn (HasMany $query): HasMany => $query->where('is_active', true)
                    ->whereHas('fabric', fn ($fabric) => $fabric->where('is_active', true))
                    ->where(fn ($material) => $material->whereNull('lining_id')->orWhereHas('lining', fn ($lining) => $lining->where('is_active', true)))
                    ->with(['fabric', 'lining'])->orderBy('id'),
                'curtainPricingProfile.pleatOptions' => fn (HasMany $query): HasMany => $query->where('is_active', true)->orderByDesc('is_default')->orderBy('id'),
                'curtainPricingProfile.rodOptions' => fn (HasMany $query): HasMany => $query->where('is_active', true)->orderBy('name'),
            ]);
        }

        return view('products.show', ['product' => $product]);
    }
}
