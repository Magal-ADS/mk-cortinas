<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveProductColorRequest;
use App\Models\Product;
use App\Models\ProductColor;
use Illuminate\Http\RedirectResponse;

class ProductColorController extends Controller
{
    public function store(SaveProductColorRequest $request, Product $product): RedirectResponse
    {
        $product->colors()->create($request->validated());

        return redirect()->route('admin.products.edit', $product)->with('status', 'Cor adicionada.');
    }

    public function update(SaveProductColorRequest $request, Product $product, ProductColor $color): RedirectResponse
    {
        $color->update($request->validated());

        return redirect()->route('admin.products.edit', $product)->with('status', 'Cor atualizada.');
    }
}
