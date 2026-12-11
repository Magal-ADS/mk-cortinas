<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['product_id', 'inversion_height_limit_cm', 'inversion_margin_cm', 'cut_margin_cm', 'useful_part_width_cm', 'max_single_rod_cm', 'long_rod_segments', 'is_active'])]
class CurtainPricingProfile extends Model
{
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function materialCombinations(): HasMany
    {
        return $this->hasMany(MaterialCombination::class);
    }

    public function pleatOptions(): HasMany
    {
        return $this->hasMany(PleatOption::class);
    }

    public function rodOptions(): HasMany
    {
        return $this->hasMany(RodOption::class);
    }

    public function installationRules(): HasMany
    {
        return $this->hasMany(InstallationRule::class);
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
