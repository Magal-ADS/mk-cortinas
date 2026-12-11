<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['curtain_pricing_profile_id', 'fabric_id', 'lining_id', 'price_per_meter_cents', 'is_active'])]
class MaterialCombination extends Model
{
    public function fabric(): BelongsTo
    {
        return $this->belongsTo(Fabric::class);
    }

    public function lining(): BelongsTo
    {
        return $this->belongsTo(Lining::class);
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
