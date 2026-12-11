<?php

namespace App\Support;

use App\Enums\PricingMethod;
use App\Models\Product;
use App\Models\ProductColor;

class QuoteCalculator
{
    /**
     * @return array{items: list<array{description: string, details: string|null, amount_cents: int, amount: string}>, total_cents: int, total: string}
     */
    public function calculate(Product $product, ProductColor $color, int $widthCm, int $heightCm, bool $includeInstallation, bool $includeTechnicalVisit): array
    {
        $productPrice = match ($product->pricing_method) {
            PricingMethod::Fixed => $product->unit_price_cents,
            PricingMethod::SquareMeter => intdiv($product->unit_price_cents * $widthCm * $heightCm + 5000, 10000),
            PricingMethod::LinearMeter => intdiv($product->unit_price_cents * $widthCm + 50, 100),
        };

        $priceDetails = match ($product->pricing_method) {
            PricingMethod::Fixed => 'Preço fixo',
            PricingMethod::SquareMeter => number_format($widthCm * $heightCm / 10000, 2, ',', '.').' m² × '.$this->formatMoney($product->unit_price_cents).'/m²',
            PricingMethod::LinearMeter => number_format($widthCm / 100, 2, ',', '.').' m × '.$this->formatMoney($product->unit_price_cents).'/m',
        };

        $items = [
            $this->item($product->name.' — '.$color->name, $productPrice, $priceDetails),
        ];

        if ($includeInstallation && $product->installation_price_cents !== null) {
            $items[] = $this->item('Instalação', $product->installation_price_cents);
        }

        if ($includeTechnicalVisit && $product->technical_visit_price_cents !== null) {
            $items[] = $this->item('Visita técnica', $product->technical_visit_price_cents);
        }

        $totalCents = array_sum(array_column($items, 'amount_cents'));

        return [
            'items' => $items,
            'total_cents' => $totalCents,
            'total' => $this->formatMoney($totalCents),
        ];
    }

    /** @return array{description: string, details: string|null, amount_cents: int, amount: string} */
    private function item(string $description, int $amountCents, ?string $details = null): array
    {
        return [
            'description' => $description,
            'details' => $details,
            'amount_cents' => $amountCents,
            'amount' => $this->formatMoney($amountCents),
        ];
    }

    private function formatMoney(int $amountCents): string
    {
        return 'R$ '.number_format($amountCents / 100, 2, ',', '.');
    }
}
