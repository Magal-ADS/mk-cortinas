<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PricingMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaveProductRequest;
use App\Models\CurtainModel;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::query()->with('curtainModel')->withCount(['colors', 'images'])->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Product);
    }

    public function store(SaveProductRequest $request): RedirectResponse
    {
        $attributes = $request->safe()->except(['unit_price', 'installation_price', 'technical_visit_price']);
        $attributes['unit_price_cents'] = $request->unitPriceCents();
        $attributes['installation_price_cents'] = $request->installationPriceCents();
        $attributes['technical_visit_price_cents'] = $request->technicalVisitPriceCents();
        $product = Product::query()->create($attributes);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Produto cadastrado. Adicione cores e fotos antes de divulgá-lo.');
    }

    public function edit(Product $product): View
    {
        $product->load(['colors' => fn ($query) => $query->orderBy('name'), 'images']);

        return $this->form($product);
    }

    public function update(SaveProductRequest $request, Product $product): RedirectResponse
    {
        $attributes = $request->safe()->except(['unit_price', 'installation_price', 'technical_visit_price']);
        $attributes['unit_price_cents'] = $request->unitPriceCents();
        $attributes['installation_price_cents'] = $request->installationPriceCents();
        $attributes['technical_visit_price_cents'] = $request->technicalVisitPriceCents();
        $product->update($attributes);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Produto atualizado.');
    }

    private function form(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'models' => CurtainModel::query()->orderBy('name')->get(),
            'pricingMethods' => PricingMethod::cases(),
        ]);
    }
}
