<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculateQuoteRequest;
use App\Models\Product;
use App\Support\QuoteCalculator;
use Illuminate\Http\JsonResponse;

class ProductQuoteController extends Controller
{
    public function __invoke(CalculateQuoteRequest $request, Product $product, QuoteCalculator $calculator): JsonResponse
    {
        abort_unless($product->is_active && $product->curtainModel->is_active, 404);

        $color = $product->colors()->findOrFail($request->integer('color_id'));

        return response()->json($calculator->calculate(
            $product,
            $color,
            $request->integer('width_cm'),
            $request->integer('height_cm'),
            $request->boolean('include_installation'),
            $request->boolean('include_technical_visit'),
        ));
    }
}
