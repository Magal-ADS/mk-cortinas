<?php

namespace App\Support;

use App\Models\CurtainPricingProfile;

class AdminPartSuggestion
{
    /** @var array<int, array<int, int>> */
    private const PARTS_BY_WIDTH_AND_MULTIPLIER = [
        200 => [2 => 2],
        280 => [2 => 2, 3 => 3],
        300 => [2 => 2],
        350 => [2 => 2, 3 => 3],
        400 => [2 => 3, 3 => 4],
        500 => [2 => 4],
        600 => [2 => 5],
    ];

    public function forDimensions(CurtainPricingProfile $profile, int $widthCm, int $heightCm, int $pleatOptionId): ?int
    {
        if ($heightCm <= $profile->inversion_height_limit_cm) {
            return null;
        }

        $pleat = $profile->pleatOptions()->whereKey($pleatOptionId)->where('is_active', true)->first();

        if ($pleat === null) {
            return null;
        }

        $hasConfiguredParts = $pleat->partRules()
            ->where('is_active', true)
            ->where('min_width_cm', '<=', $widthCm)
            ->where('max_width_cm', '>=', $widthCm)
            ->exists();

        if ($hasConfiguredParts) {
            return null;
        }

        return self::PARTS_BY_WIDTH_AND_MULTIPLIER[$widthCm][$pleat->inversion_multiplier] ?? null;
    }
}
