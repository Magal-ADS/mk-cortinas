<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['pleat_option_id', 'min_width_cm', 'max_width_cm', 'parts', 'is_active'])]
class PartRule extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
