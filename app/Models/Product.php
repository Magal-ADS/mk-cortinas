<?php

namespace App\Models;

use App\Enums\PricingMethod;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['curtain_model_id', 'name', 'slug', 'description', 'image_path', 'is_active', 'pricing_method', 'unit_price_cents', 'min_width_cm', 'max_width_cm', 'min_height_cm', 'max_height_cm', 'installation_price_cents', 'technical_visit_price_cents'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function curtainModel(): BelongsTo
    {
        return $this->belongsTo(CurtainModel::class);
    }

    public function colors(): HasMany
    {
        return $this->hasMany(ProductColor::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('position')->orderBy('id');
    }

    public function curtainPricingProfile(): HasOne
    {
        return $this->hasOne(CurtainPricingProfile::class);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'pricing_method' => PricingMethod::class,
            'unit_price_cents' => 'integer',
            'installation_price_cents' => 'integer',
            'technical_visit_price_cents' => 'integer',
        ];
    }
}
