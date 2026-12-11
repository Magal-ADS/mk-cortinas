<?php

namespace App\Http\Controllers;

use App\Enums\PricingMethod;
use App\Http\Requests\CalculateQuoteRequest;
use App\Models\Product;
use App\Support\CurtainQuoteCalculator;
use App\Support\QuoteCalculator;
use Illuminate\Http\JsonResponse;

class ProductQuoteController extends Controller
{
    public function __invoke(CalculateQuoteRequest $request, Product $product, QuoteCalculator $calculator, CurtainQuoteCalculator $curtainCalculator): JsonResponse
    {
        abort_unless($product->is_active && $product->curtainModel->is_active, 404);

        $color = $product->colors()->findOrFail($request->integer('color_id'));

        if ($product->pricing_method === PricingMethod::CustomCurtain) {
            $quote = $curtainCalculator->calculate(
                $product,
                $request->integer('width_cm'),
                $request->integer('height_cm'),
                $request->integer('material_combination_id'),
                $request->integer('pleat_option_id'),
                $request->integer('rod_option_id'),
            );

            if ($quote['status'] !== 'ready') {
                return response()->json([
                    'status' => 'manual_review',
                    'message' => 'Esta combinação precisa ser confirmada pela loja. Entre em contato para receber seu orçamento.',
                    'items' => [],
                    'total' => null,
                ]);
            }

            return response()->json([
                'status' => 'ready',
                'items' => [
                    ['description' => $product->name.' — '.$color->name, 'details' => $quote['fabric_name'].($quote['lining_name'] ? ' + '.$quote['lining_name'] : '').' · Varão incluso', 'amount' => null],
                    ['description' => 'Instalação inclusa', 'details' => null, 'amount' => null],
                ],
                'total' => 'R$ '.number_format($quote['total_cents'] / 100, 2, ',', '.'),
            ]);
        }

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
