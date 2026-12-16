<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PricingMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\CalculateAdminQuoteRequest;
use App\Models\Product;
use App\Support\AdminInstallationSuggestion;
use App\Support\AdminPartSuggestion;
use App\Support\CurtainQuoteCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminQuoteController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()->where('pricing_method', PricingMethod::CustomCurtain)->orderBy('name')->get();
        $product = $request->filled('product')
            ? $products->firstWhere('slug', $request->query('product'))
            : $products->first();

        abort_if($request->filled('product') && ! $product, 404);

        return $this->form($product);
    }

    public function calculate(CalculateAdminQuoteRequest $request, CurtainQuoteCalculator $calculator, AdminInstallationSuggestion $installationSuggestion, AdminPartSuggestion $partSuggestion): View
    {
        $input = $request->validated();
        $product = Product::query()->findOrFail($input['product_id']);
        $suggestedInstallationCents = $request->filled('installation_price')
            ? null
            : $installationSuggestion->forDimensions($product->curtainPricingProfile, $input['width_cm'], $input['height_cm']);
        $installationCents = $request->filled('installation_price')
            ? $this->installationCents($input['installation_price'])
            : $suggestedInstallationCents;
        $suggestedParts = $request->filled('parts_override')
            ? null
            : $partSuggestion->forDimensions($product->curtainPricingProfile, $input['width_cm'], $input['height_cm'], $input['pleat_option_id']);
        $parts = $request->filled('parts_override') ? $input['parts_override'] : $suggestedParts;

        if ($suggestedInstallationCents !== null) {
            $input['installation_price'] = number_format($suggestedInstallationCents / 100, 2, ',', '');
        }

        if ($suggestedParts !== null) {
            $input['parts_override'] = $suggestedParts;
        }

        $quote = $calculator->calculate(
            $product,
            $input['width_cm'],
            $input['height_cm'],
            $input['material_combination_id'],
            $input['pleat_option_id'],
            $input['rod_option_id'],
            $parts,
            $installationCents,
        );

        $quote['uses_adjustment'] = $installationCents !== null || $parts !== null;
        $quote['installation_suggested'] = $suggestedInstallationCents !== null;
        $quote['parts_suggested'] = $suggestedParts !== null;

        return $this->form($product, $input, $quote);
    }

    /**
     * @param  array<string, int|string|null>  $input
     * @param  array<string, int|string|array|null>|null  $quote
     */
    private function form(?Product $product, array $input = [], ?array $quote = null): View
    {
        $products = Product::query()->where('pricing_method', PricingMethod::CustomCurtain)->orderBy('name')->get();

        $product?->load([
            'curtainPricingProfile.materialCombinations' => fn ($query) => $query->where('is_active', true)
                ->whereHas('fabric', fn ($fabric) => $fabric->where('is_active', true))
                ->where(fn ($material) => $material->whereNull('lining_id')->orWhereHas('lining', fn ($lining) => $lining->where('is_active', true)))
                ->with(['fabric', 'lining'])->orderBy('id'),
            'curtainPricingProfile.pleatOptions' => fn ($query) => $query->where('is_active', true)->orderByDesc('is_default')->orderBy('id'),
            'curtainPricingProfile.rodOptions' => fn ($query) => $query->where('is_active', true)->orderBy('name'),
        ]);

        return view('admin.quotes.index', [
            'products' => $products,
            'product' => $product,
            'input' => $input,
            'quote' => $quote,
            'reviewReasons' => $quote !== null && $quote['status'] !== 'ready' ? $this->reviewReasons($quote, $input) : [],
        ]);
    }

    /**
     * @param  array<string, int|string|array|null>  $quote
     * @param  array<string, int|string|null>  $input
     * @return list<string>
     */
    private function reviewReasons(array $quote, array $input): array
    {
        $width = number_format($input['width_cm'] / 100, 2, ',', '.');
        $height = number_format($input['height_cm'] / 100, 2, ',', '.');

        return array_map(fn (string $reason): string => match ($reason) {
            'profile' => 'Este produto ainda não tem um perfil de cálculo completo e ativo.',
            'material' => 'A combinação de tecido e forro não está disponível neste produto.',
            'pleat' => 'A opção de franzimento não está disponível neste produto.',
            'rod' => 'O modelo de varão não está disponível neste produto.',
            'parts_missing' => "Ainda não foi definida a quantidade de partes para {$width} m de largura com este franzimento.",
            'parts_conflict' => "Há mais de uma regra de partes para {$width} m de largura com este franzimento.",
            'parts_invalid' => "A quantidade de partes cadastrada para {$width} m precisa ser corrigida.",
            'rod_price_missing' => "Ainda não há preço de varão para {$width} m de largura.",
            'installation_missing' => "Ainda não há preço de instalação para {$width} × {$height} m.",
            'installation_conflict' => "Há mais de um preço de instalação para {$width} × {$height} m.",
            default => 'Esta combinação ainda não tem todas as regras necessárias.',
        }, $quote['reasons'] ?? []);
    }

    private function installationCents(string $price): int
    {
        [$reais, $centavos] = array_pad(explode('.', str_replace(',', '.', $price), 2), 2, '0');

        return ((int) $reais * 100) + (int) str_pad($centavos, 2, '0');
    }
}
