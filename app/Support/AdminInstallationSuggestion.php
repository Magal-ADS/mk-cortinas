<?php

namespace App\Support;

use App\Models\CurtainPricingProfile;

class AdminInstallationSuggestion
{
    public function forDimensions(CurtainPricingProfile $profile, int $widthCm, int $heightCm): ?int
    {
        $hasConfiguredPrice = $profile->installationRules()
            ->where('is_active', true)
            ->where('min_width_cm', '<=', $widthCm)
            ->where('max_width_cm', '>=', $widthCm)
            ->where('min_height_cm', '<=', $heightCm)
            ->where('max_height_cm', '>=', $heightCm)
            ->exists();

        if ($hasConfiguredPrice) {
            return null;
        }

        $points = $profile->installationRules()
            ->where('is_active', true)
            ->where('min_width_cm', $widthCm)
            ->where('max_width_cm', $widthCm)
            ->whereColumn('min_height_cm', 'max_height_cm')
            ->orderBy('min_height_cm')
            ->get(['min_height_cm', 'price_cents']);

        $lower = null;
        $upper = null;

        foreach ($points as $point) {
            if ($point->min_height_cm === $heightCm) {
                return null;
            }

            if ($point->min_height_cm < $heightCm) {
                $lower = $point;

                continue;
            }

            $upper = $point;

            break;
        }

        if ($lower === null || $upper === null || $upper->min_height_cm > 450) {
            return null;
        }

        $heightSteps = intdiv($heightCm - $lower->min_height_cm + 19, 20);

        return max($upper->price_cents, $lower->price_cents + ($heightSteps * 1000));
    }
}
