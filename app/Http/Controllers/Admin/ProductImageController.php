<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadProductImagesRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function store(UploadProductImagesRequest $request, Product $product): RedirectResponse
    {
        foreach ($request->file('images') as $file) {
            $path = $file->store('products/'.$product->id, 'public');
            $product->images()->create(['path' => $path, 'alt_text' => $product->name]);
        }

        return redirect()->route('admin.products.edit', $product)->with('status', 'Fotos adicionadas.');
    }

    public function update(Product $product, ProductImage $image): RedirectResponse
    {
        $product->images()->update(['position' => 1]);
        $product->images()->whereKey($image->id)->update(['position' => 0]);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Foto principal atualizada.');
    }

    public function destroy(Product $product, ProductImage $image): RedirectResponse
    {
        $image->delete();
        Storage::disk('public')->delete($image->path);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Foto removida.');
    }
}
