<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['curtain_pricing_profile_id', 'name', 'is_active'])]
class RodOption extends Model
{
    public function prices(): HasMany
    {
        return $this->hasMany(RodPrice::class);
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
