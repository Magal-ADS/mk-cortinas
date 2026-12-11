<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['curtain_pricing_profile_id', 'min_width_cm', 'max_width_cm', 'min_height_cm', 'max_height_cm', 'price_cents', 'is_active'])]
class InstallationRule extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
