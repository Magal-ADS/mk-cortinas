<?php

namespace App\Support;

use App\Models\CurtainPricingProfile;
use App\Models\Product;

class CurtainQuoteCalculator
{
    /** @return array<string, int|string|array|null> */
    public function calculate(Product $product, int $widthCm, int $heightCm, int $materialCombinationId, int $pleatOptionId, int $rodOptionId, ?int $partsOverride = null, ?int $installationCentsOverride = null): array
    {
        $profile = $product->curtainPricingProfile;

        if (! $profile?->is_active || ! $this->validProfile($profile)) {
            return $this->manualReview(['profile']);
        }

        $material = $profile->materialCombinations()
            ->whereKey($materialCombinationId)
            ->where('is_active', true)
            ->whereHas('fabric', fn ($query) => $query->where('is_active', true))
            ->where(fn ($query) => $query->whereNull('lining_id')->orWhereHas('lining', fn ($lining) => $lining->where('is_active', true)))
            ->first();
        $pleat = $profile->pleatOptions()->whereKey($pleatOptionId)->where('is_active', true)->first();
        $rod = $profile->rodOptions()->whereKey($rodOptionId)->where('is_active', true)->first();

        $reasons = [];

        if (! $material) {
            $reasons[] = 'material';
        }

        if (! $pleat || $pleat->inversion_multiplier < 1) {
            $reasons[] = 'pleat';
        }

        if (! $rod) {
            $reasons[] = 'rod';
        }

        if ($reasons !== []) {
            return $this->manualReview($reasons);
        }

        $parts = null;
        $consumptionCm = null;

        if ($heightCm <= $profile->inversion_height_limit_cm) {
            $consumptionCm = ($widthCm * $pleat->inversion_multiplier) + $profile->inversion_margin_cm;
        } elseif ($partsOverride !== null && $partsOverride > 0) {
            $parts = $partsOverride;
            $consumptionCm = ($heightCm + $profile->cut_margin_cm) * $parts;
        } else {
            $rules = $pleat->partRules()
                ->where('is_active', true)
                ->where('min_width_cm', '<=', $widthCm)
                ->where('max_width_cm', '>=', $widthCm)
                ->limit(2)
                ->get();

            if ($rules->isEmpty()) {
                $reasons[] = 'parts_missing';
            } elseif ($rules->count() > 1) {
                $reasons[] = 'parts_conflict';
            } elseif ($rules->first()->parts < 1) {
                $reasons[] = 'parts_invalid';
            } else {
                $parts = $rules->first()->parts;
                $consumptionCm = ($heightCm + $profile->cut_margin_cm) * $parts;
            }
        }

        $segments = $widthCm > $profile->max_single_rod_cm ? $profile->long_rod_segments : 1;
        $requiredRodLengthCm = intdiv($widthCm + $segments - 1, $segments);
        $rodPrice = $rod->prices()
            ->where('is_selectable', true)
            ->where('length_cm', '>=', $requiredRodLengthCm)
            ->orderBy('length_cm')
            ->first();

        if (! $rodPrice) {
            $reasons[] = 'rod_price_missing';
        }

        $installationCents = $installationCentsOverride;

        if ($installationCents === null) {
            $installationRules = $profile->installationRules()
                ->where('is_active', true)
                ->where('min_width_cm', '<=', $widthCm)
                ->where('max_width_cm', '>=', $widthCm)
                ->where('min_height_cm', '<=', $heightCm)
                ->where('max_height_cm', '>=', $heightCm)
                ->limit(2)
                ->get();

            if ($installationRules->isEmpty()) {
                $reasons[] = 'installation_missing';
            } elseif ($installationRules->count() > 1) {
                $reasons[] = 'installation_conflict';
            } else {
                $installationCents = $installationRules->first()->price_cents;
            }
        }

        if ($reasons !== []) {
            return $this->manualReview($reasons);
        }

        $curtainCents = intdiv(($consumptionCm * $material->price_per_meter_cents) + 50, 100);
        $rodCents = $segments * $rodPrice->price_cents;
        $material->loadMissing(['fabric', 'lining']);

        return [
            'status' => 'ready',
            'total_cents' => $curtainCents + $rodCents + $installationCents,
            'curtain_cents' => $curtainCents,
            'rod_cents' => $rodCents,
            'installation_cents' => $installationCents,
            'consumption_cm' => $consumptionCm,
            'parts' => $parts,
            'rod_length_cm' => $rodPrice->length_cm,
            'rod_segments' => $segments,
            'fabric_name' => $material->fabric->name,
            'lining_name' => $material->lining?->name,
            'available_pleat_width_cm' => $parts === null ? null : $parts * $profile->useful_part_width_cm,
        ];
    }

    private function validProfile(CurtainPricingProfile $profile): bool
    {
        return $profile->inversion_height_limit_cm > 0
            && $profile->useful_part_width_cm > 0
            && $profile->max_single_rod_cm > 0
            && $profile->long_rod_segments > 0;
    }

    /**
     * @param  list<string>  $reasons
     * @return array{status: string, reasons: list<string>}
     */
    private function manualReview(array $reasons): array
    {
        return ['status' => 'manual_review', 'reasons' => $reasons];
    }
}
