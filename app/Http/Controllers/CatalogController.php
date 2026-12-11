<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CatalogController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_active && $product->curtainModel->is_active && $product->colors()->where('is_active', true)->exists(), 404);

        $product->load(['colors' => fn (HasMany $query): HasMany => $query->where('is_active', true)->orderBy('name'), 'images']);

        return view('products.show', ['product' => $product]);
    }
}
