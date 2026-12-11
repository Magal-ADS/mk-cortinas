<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['curtain_pricing_profile_id', 'name', 'inversion_multiplier', 'is_default', 'is_active'])]
class PleatOption extends Model
{
    public function partRules(): HasMany
    {
        return $this->hasMany(PartRule::class);
    }

    protected function casts(): array
    {
        return ['is_default' => 'boolean', 'is_active' => 'boolean'];
    }
}
